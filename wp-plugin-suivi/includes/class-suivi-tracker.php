<?php
/**
 * Moteur de suivi — portage de src/tracker.js (partie FFE).
 *
 * Croise les joueurs suivis avec les tournois dont les résultats sont en ligne
 * et construit l'état du tableau de bord.
 *
 * DIFFÉRENCE DE STRUCTURE AVEC L'ORIGINAL, et pourquoi.
 * L'app Node fait tout en un passage, quatre requêtes en parallèle (~30 s au
 * premier scan, un millier de requêtes). En PHP sous WordPress, un cron est
 * souvent coupé au bout de 30 à 60 s : un passage unique échouerait. Le moteur
 * est donc REPRENABLE :
 *   - chaque passage a un budget de temps (config `budgetSecondes`) ; au-delà,
 *     plus aucune requête n'est lancée et le passage se termine proprement ;
 *   - tout ce qui est lu est mis en cache (listes des mois, fiches,
 *     participants, détails), le passage suivant reprend où on s'est arrêté ;
 *   - les tournois EN COURS des joueurs suivis sont relus en premier (le direct
 *     est ce qui compte), la découverte de nouveaux tournois vient ensuite ;
 *   - l'état est reconstruit à chaque passage avec tout ce qui est en cache.
 * Sans limite de budget, le résultat est celui de l'original (vérifié par
 * parité sur fixtures).
 *
 * Complément chess-results (tournois hors homologation française) : après la
 * FFE, sur le même budget. La recherche par joueur est en cache (6 h par
 * défaut), les fiches sont relues à chaque passage tant que le tournoi n'est
 * pas fini, au plus une fois par jour ensuite.
 *
 * @package Suivi_Tournoi
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'SUIVI_CLI' ) ) {
	exit;
}

/** Levée quand le budget de temps d'un passage est consommé. */
class Suivi_Budget_Epuise extends RuntimeException {}

class Suivi_Tracker {

	/**
	 * Liste d'un mois considérée fraîche pendant… (s), selon le mois. Une liste
	 * fait 5 à 15 pages et la FFE met jusqu'à 20 s par page : relue toutes les
	 * heures, elle mangeait la moitié des passages. Le mois en cours est celui
	 * où apparaissent les tournois qui commencent ; le précédent ne reçoit plus
	 * que des résultats tardifs ; le suivant est presque vide.
	 */
	const TTL_MOIS_COURANT   = 2 * 3600;
	const TTL_MOIS_PRECEDENT = 12 * 3600;
	const TTL_MOIS_SUIVANT   = 6 * 3600;
	/** Une lecture de liste commencée reste reprenable pendant… (s). */
	const TTL_REPRISE = 3600;
	/** Fiche d'un tournoi non terminé relue au plus tous les… (s). */
	const TTL_FICHE = 6 * 3600;
	/** Détail d'un tournoi terminé relu au plus tous les… (s) : saisies tardives de l'arbitre. */
	const TTL_DETAIL_FINI = 24 * 3600;
	/**
	 * Une lecture en échec n'est retentée qu'après… (s). Sans ce cache négatif,
	 * une page cassée serait retentée à chaque passage et, sous budget serré,
	 * pourrait consommer tout le budget à chaque fois : le scan ne finirait jamais.
	 */
	const TTL_ECHEC = 3600;
	/**
	 * Un tournoi en cours n'est pas relu plus souvent que… (s). Une ronde dure
	 * au moins une heure : relire toutes les 4 minutes suffit au direct, et un
	 * scan complet (passages enchaînés) ne gaspille plus son temps à relire
	 * sans cesse les mêmes pages.
	 */
	const TTL_DIRECT = 240;
	/**
	 * Part du budget d'un passage laissée à la FFE quand chess-results est
	 * actif. Sans cette réserve, la FFE (relecture du direct, découverte)
	 * consommait tout le budget et la recherche chess-results — trois requêtes
	 * indivisibles — n'aboutissait jamais (trouvé par les tests).
	 */
	const PART_FFE = 0.75;
	/**
	 * Part de la FFE tant que des joueurs n'ont JAMAIS été cherchés sur
	 * chess-results (premier scan, joueurs ajoutés) : à 25 %, 114 recherches
	 * prenaient des heures et une compétition internationale en cours (ex.
	 * championnat d'Europe jeunes) restait invisible pendant tout ce temps.
	 */
	const PART_FFE_RATTRAPAGE = 0.4;

	/** @var Suivi_Store_Interface */
	private $store;
	/** @var Suivi_FFE */
	private $ffe;
	/** @var Suivi_ChessResults */
	private $cr;
	/** @var float|null Échéance du passage en cours (microtime), null = sans limite. */
	private $echeance = null;
	/** @var float|null Fin du passage entier (microtime), pour borner l'attente d'une requête. */
	private $fin_passage = null;
	/** @var bool Le budget a-t-il été atteint pendant ce passage ? */
	private $budget_atteint = false;
	/** @var array Fiches de tournoi à lire (refs, les plus proches d'aujourd'hui d'abord). */
	private $fiches_a_lire = array();
	/** @var array Refs dont le détail a été lu pendant ce passage. */
	private $lus = array();

	/**
	 * @param Suivi_Store_Interface $store
	 * @param callable              $transport fn(string $url, array $opts): ['body', 'content_type'
	 *                                         (+ 'status', 'headers' si $opts['redirection'] === 0)] ;
	 *                                         lève une exception sur erreur HTTP.
	 * @param array                 $options   delaiChessResultsMs (politesse, 350 par défaut).
	 */
	public function __construct( Suivi_Store_Interface $store, $transport, $options = array() ) {
		$this->store = $store;
		$budgete     = function ( $url, $opts ) use ( $transport ) {
			if ( null !== $this->echeance && microtime( true ) >= $this->echeance ) {
				$this->budget_atteint = true;
				throw new Suivi_Budget_Epuise( 'Budget de temps du passage atteint' );
			}
			return call_user_func( $transport, $url, $this->borner( $opts ) );
		};
		// Transport groupé (requêtes envoyées ensemble), même contrôle de budget.
		$multi = isset( $options['transportMultiple'] ) ? $options['transportMultiple'] : null;
		$budgete_multi = $multi ? function ( $requetes ) use ( $multi ) {
			if ( null !== $this->echeance && microtime( true ) >= $this->echeance ) {
				$this->budget_atteint = true;
				throw new Suivi_Budget_Epuise( 'Budget de temps du passage atteint' );
			}
			foreach ( $requetes as $k => $r ) {
				$requetes[ $k ]['opts'] = $this->borner( isset( $r['opts'] ) ? $r['opts'] : array() );
			}
			return call_user_func( $multi, $requetes );
		} : null;
		$this->ffe   = new Suivi_FFE( $budgete, $budgete_multi );
		$this->cr    = new Suivi_ChessResults(
			$budgete,
			isset( $options['delaiChessResultsMs'] ) ? $options['delaiChessResultsMs'] : 350,
			$budgete_multi
		);
	}

	/**
	 * Délai d'attente d'une requête borné par ce qui reste au passage (entre 5
	 * et 30 s) : une page FFE à 30 s bloquait tout son lot et faisait déborder
	 * le passage, au détriment de chess-results.
	 */
	private function borner( $opts ) {
		if ( null !== $this->fin_passage ) {
			$opts['timeout'] = (int) max( 5, min( 30, ceil( $this->fin_passage - microtime( true ) ) + 2 ) );
		}
		return $opts;
	}

	public function ffe() {
		return $this->ffe;
	}

	// ---------------------------------------------------------------------
	// Fenêtre et tournoi effectif
	// ---------------------------------------------------------------------

	/** Les mois à interroger pour couvrir la fenêtre [avant, après]. */
	private static function mois_a_scanner( $avant, $apres ) {
		// Tous les mois entre les deux bornes : avec une fenêtre de plus d'un
		// mois (« depuis le 1er septembre »), ceux du milieu comptent aussi.
		$de  = Suivi_Horloge::shift( Suivi_Horloge::today(), -$avant );
		$a_  = Suivi_Horloge::shift( Suivi_Horloge::today(), $apres );
		$i   = (int) substr( $de, 0, 4 ) * 12 + (int) substr( $de, 5, 2 ) - 1;
		$fin = (int) substr( $a_, 0, 4 ) * 12 + (int) substr( $a_, 5, 2 ) - 1;
		$out = array();
		for ( ; $i <= $fin; $i++ ) {
			$out[] = array( 'mois' => $i % 12 + 1, 'annee' => intdiv( $i, 12 ) );
		}
		return $out;
	}

	private static function ttl_mois( $mm ) {
		$courant = (int) substr( Suivi_Horloge::today(), 0, 4 ) * 12 + (int) substr( Suivi_Horloge::today(), 5, 2 );
		$ecart   = $mm['annee'] * 12 + $mm['mois'] - $courant;
		return 0 === $ecart ? self::TTL_MOIS_COURANT : ( $ecart < 0 ? self::TTL_MOIS_PRECEDENT : self::TTL_MOIS_SUIVANT );
	}

	/**
	 * Tournoi tel que le moteur le voit : données de la liste du mois, complétées
	 * et corrigées par la fiche (qui fait foi : dates exactes, nom complet).
	 */
	private static function tournoi( $cache, $ref ) {
		$t = isset( $cache['tournois'][ $ref ] ) ? $cache['tournois'][ $ref ] : array( 'ref' => (string) $ref );
		if ( isset( $cache['fiches'][ $ref ] ) ) {
			$f = $cache['fiches'][ $ref ];
			unset( $f['lueA'], $f['echecA'] );
			$t = array_merge( $t, $f );
		}
		return $t;
	}

	/** Lit les fiches en attente par lots de 4, jusqu'à $fin (microtime) ou au budget. */
	private function lire_fiches( &$cache, &$erreurs, $fin = null ) {
		$now  = Suivi_Horloge::ts();
		$lues = array();
		foreach ( array_chunk( $this->fiches_a_lire, Suivi_FFE::PARALLELE ) as $lot ) {
			if ( $this->budget_atteint || ( null !== $fin && microtime( true ) >= $fin ) ) {
				break;
			}
			$lues += $this->ffe->fiches_tournois( $lot );
		}
		foreach ( $lues as $ref => $f ) {
			if ( $f instanceof Throwable ) {
				$erreurs[]                         = "Fiche $ref : " . $f->getMessage();
				$cache['fiches'][ $ref ]['echecA'] = $now; // données déjà lues conservées
			} else {
				$cache['fiches'][ $ref ] = $f + array( 'lueA' => $now );
			}
		}
		$this->fiches_a_lire = array();
	}

	/**
	 * Ce qui n'a jamais été lu passe avant les simples rafraîchissements (délai
	 * de fraîcheur écoulé) : sinon, le lendemain d'un scan, la relecture des
	 * listes d'hier retardait sans fin les derniers tournois découverts.
	 */
	private static function jamais_lus_d_abord( $refs, $deja ) {
		$neufs = array();
		$vus   = array();
		foreach ( $refs as $ref ) {
			if ( isset( $deja[ $ref ] ) ) {
				$vus[] = $ref;
			} else {
				$neufs[] = $ref;
			}
		}
		return array_merge( $neufs, $vus );
	}

	/** Refs triées par écart entre leur date de début et aujourd'hui (le plus proche d'abord). */
	private static function par_proximite( $refs, $cache ) {
		// Ordre de lecture : la région du club d'abord (Alpes-Maritimes, puis le
		// reste de PACA), les tournois déjà commencés avant ceux à venir, puis le
		// plus proche d'aujourd'hui. Tout finit par être lu : seul l'ordre change.
		$region = array( '06' => 0, '83' => 1, '13' => 1, '04' => 1, '05' => 1, '84' => 1 );
		$auj    = Suivi_Horloge::parse( Suivi_Horloge::today() );
		$cle    = array();
		foreach ( $refs as $ref ) {
			$t     = self::tournoi( $cache, $ref );
			$dept  = isset( $t['dept'] ) ? str_pad( (string) $t['dept'], 2, '0', STR_PAD_LEFT ) : '';
			$d     = ! empty( $t['dateDebut'] ) ? Suivi_Horloge::parse( $t['dateDebut'] ) : null;
			$cle[ $ref ] = array(
				isset( $region[ $dept ] ) ? $region[ $dept ] : 2,
				null !== $d && $d <= $auj ? 0 : 1,
				null !== $d ? abs( $d - $auj ) : PHP_INT_MAX,
			);
		}
		$refs = array_values( $refs );
		usort(
			$refs,
			function ( $a, $b ) use ( $cle ) {
				return $cle[ $a ] <=> $cle[ $b ] ?: strcmp( (string) $a, (string) $b );
			}
		);
		return $refs;
	}

	/** Une entrée de cache a-t-elle échoué récemment (à ne pas retenter) ? */
	private static function echec_recent( $entree ) {
		return is_array( $entree ) && isset( $entree['echecA'] ) && Suivi_Horloge::ts() - $entree['echecA'] < self::TTL_ECHEC;
	}

	private static function fin( $t ) {
		return ! empty( $t['dateFin'] ) ? $t['dateFin'] : ( ! empty( $t['dateDebut'] ) ? $t['dateDebut'] : null );
	}

	private static function fini( $t ) {
		$fin = self::fin( $t );
		return $fin && strcmp( $fin, Suivi_Horloge::today() ) < 0;
	}

	private static function dans_fenetre( $t, $debut, $fin_fenetre ) {
		$fin = self::fin( $t );
		return $fin && ! empty( $t['dateDebut'] )
			&& strcmp( $fin, $debut ) >= 0 && strcmp( $t['dateDebut'], $fin_fenetre ) <= 0;
	}

	private static function v( $tab, $cle, $defaut = null ) {
		return ( is_array( $tab ) && isset( $tab[ $cle ] ) ) ? $tab[ $cle ] : $defaut;
	}

	/** Première valeur non nulle (équivalent de a ?? b ?? c). */
	private static function premier( ...$vals ) {
		foreach ( $vals as $v ) {
			if ( null !== $v ) {
				return $v;
			}
		}
		return null;
	}

	// ---------------------------------------------------------------------
	// FFE, étape 1 : recenser les tournois de la fenêtre
	// ---------------------------------------------------------------------

	/** @return string[] Refs des tournois de la fenêtre. */
	private function recenser( $cfg, &$cache, &$erreurs ) {
		$today = Suivi_Horloge::today();
		$debut = Suivi_Horloge::shift( $today, -$cfg['joursAvant'] );
		$fin   = Suivi_Horloge::shift( $today, $cfg['joursApres'] );
		$now   = Suivi_Horloge::ts();

		foreach ( self::mois_a_scanner( $cfg['joursAvant'], $cfg['joursApres'] ) as $mm ) {
			$cle   = $mm['annee'] . '-' . $mm['mois'];
			$connu = self::v( $cache['mois'], $cle );
			if ( ( isset( $connu['a'] ) && $now - $connu['a'] < self::ttl_mois( $mm ) ) || self::echec_recent( $connu ) ) {
				continue;
			}
			// Lecture commencée par un passage précédent : on la continue, sauf
			// si elle est trop vieille (la liste a pu bouger entre-temps).
			$reprise = ( isset( $connu['reprise'], $connu['repriseA'] ) && $now - $connu['repriseA'] < self::TTL_REPRISE ) ? $connu['reprise'] : null;
			$depuis  = $reprise ? $connu['repriseA'] : $now;
			try {
				foreach ( $this->ffe->liste_tournois_mois( $mm['mois'], $mm['annee'], $reprise ) as $t ) {
					$cache['tournois'][ $t['ref'] ] = array_merge( self::v( $cache['tournois'], $t['ref'], array() ), $t );
				}
				$cache['mois'][ $cle ] = array( 'a' => $now );
			} catch ( Suivi_Budget_Epuise $e ) {
				if ( $reprise ) {
					$cache['mois'][ $cle ] = array( 'reprise' => $reprise, 'repriseA' => $depuis ) + ( isset( $connu['echecs'] ) ? array( 'echecs' => $connu['echecs'] ) : array() );
				}
				break;
			} catch ( Exception $e ) {
				$erreurs[] = "Liste {$mm['mois']}/{$mm['annee']} : " . $e->getMessage();
				// La FFE est lente (~5 s par page) et dépasse parfois le délai : une
				// lecture déjà avancée est gardée et retentée au passage suivant ;
				// au 3e échec d'affilée, on abandonne le mois pour une heure.
				$echecs = ( $reprise && isset( $connu['echecs'] ) ? $connu['echecs'] : 0 ) + 1;
				if ( $reprise && $echecs < 3 ) {
					$cache['mois'][ $cle ] = array( 'reprise' => $reprise, 'repriseA' => $depuis, 'echecs' => $echecs );
				} else {
					$cache['mois'][ $cle ] = array( 'echecA' => $now ) + ( isset( $connu['a'] ) ? array( 'a' => $connu['a'] ) : array() );
				}
			}
		}

		// Présélection sur la date de début annoncée.
		$borne   = Suivi_Horloge::shift( $debut, -14 );
		$retenus = array();
		$candidats = array();
		$a_lire    = array();
		foreach ( array_keys( $cache['tournois'] ) as $ref ) {
			$t = self::tournoi( $cache, $ref );
			if ( empty( $t['dateDebut'] ) || strcmp( $t['dateDebut'], $borne ) < 0 || strcmp( $t['dateDebut'], $fin ) > 0 ) {
				continue;
			}
			$candidats[] = $ref;
			// La fiche donne la date de fin et le nombre de rondes : relue si
			// inconnue, ou si le tournoi n'est pas fini (et pas relue récemment).
			$connu   = ! empty( $t['dateFin'] ) && null !== self::v( $t, 'nbRondes' );
			$fini    = $connu && strcmp( $t['dateFin'], Suivi_Horloge::shift( $today, -2 ) ) < 0;
			$fiche   = self::v( $cache['fiches'], $ref );
			$recente = ( isset( $fiche['lueA'] ) && $now - $fiche['lueA'] < self::TTL_FICHE ) || self::echec_recent( $fiche );
			if ( ( ! $connu || ! $fini ) && ! $recente ) {
				$a_lire[] = $ref;
			}
		}

		// Les plus proches d'aujourd'hui d'abord. Sans limite de budget, lues tout
		// de suite (résultat identique à l'original) ; sous budget, APRÈS les
		// participants : ce sont eux qui révèlent nos joueurs, et la FFE peut
		// mettre 16 s par lot de fiches (un tournoi joué la semaine dernière,
		// Menton, Cap d'Agde, attendait derrière ~500 fiches).
		$this->fiches_a_lire = self::jamais_lus_d_abord( self::par_proximite( $a_lire, $cache ), $cache['fiches'] );
		if ( null === $this->echeance ) {
			$this->lire_fiches( $cache, $erreurs );
		}

		foreach ( $candidats as $ref ) {
			if ( self::dans_fenetre( self::tournoi( $cache, $ref ), $debut, $fin ) ) {
				$retenus[] = (string) $ref;
			}
		}
		return $retenus;
	}

	// ---------------------------------------------------------------------
	// FFE, étape 2 : participants, croisement avec les joueurs suivis
	// ---------------------------------------------------------------------

	/** @return string[] Refs où au moins un joueur suivi est inscrit. */
	private function croiser( $refs, $joueurs, $cfg, &$cache, &$erreurs ) {
		$ttl  = $cfg['cacheParticipantsHeures'] * 3600;
		$now  = Suivi_Horloge::ts();
		$noms = array();
		foreach ( $joueurs as $j ) {
			$noms[ Suivi_FFE::norm_name( $j['nomComplet'] ) ] = true;
		}
		$a_lire = array();
		foreach ( $refs as $ref ) {
			$entree = self::v( $cache['participants'], $ref );
			$frais  = $entree && ( self::fini( self::tournoi( $cache, $ref ) ) || $now - $entree['fetchedAt'] < $ttl || self::echec_recent( $entree ) );
			if ( ! $frais ) {
				$a_lire[] = $ref;
			}
		}
		// Lues par lots (4 requêtes à la fois), les plus proches d'aujourd'hui
		// d'abord ; sous budget, le reste attend le passage suivant.
		if ( $a_lire && ! $this->budget_atteint ) {
			$t0    = microtime( true );
			$fin_p = ( $this->echeance && $this->fiches_a_lire ) ? $t0 + 0.6 * max( 0, $this->echeance - $t0 ) : null;
			$lues  = array();
			foreach ( array_chunk( self::jamais_lus_d_abord( self::par_proximite( $a_lire, $cache ), $cache['participants'] ), Suivi_FFE::PARALLELE ) as $lot ) {
				if ( $this->budget_atteint || ( null !== $fin_p && microtime( true ) >= $fin_p ) ) {
					break;
				}
				$lues += $this->ffe->participants_multiples( $lot );
			}
			foreach ( $lues as $ref => $p ) {
				$entree = self::v( $cache['participants'], $ref );
				if ( $p instanceof Throwable ) {
					$erreurs[] = "Participants $ref : " . $p->getMessage();
					// Liste déjà connue conservée ; échec mémorisé pour ne pas retenter en boucle.
					$cache['participants'][ $ref ] = array(
						'joueurs'   => $entree ? $entree['joueurs'] : array(),
						'fetchedAt' => $entree ? $entree['fetchedAt'] : 0,
						'echecA'    => $now,
					);
				} else {
					$cache['participants'][ $ref ] = array( 'joueurs' => $p ? $p['joueurs'] : array(), 'fetchedAt' => $now );
				}
			}
		}

		$concernes = array();
		foreach ( $refs as $ref ) {
			$entree = self::v( $cache['participants'], $ref );
			$liste  = $entree ? $entree['joueurs'] : array();
			foreach ( (array) $liste as $l ) {
				if ( isset( $noms[ Suivi_FFE::norm_name( $l['nom'] ) ] ) ) {
					$concernes[] = (string) $ref;
					break;
				}
			}
		}
		return $concernes;
	}

	// ---------------------------------------------------------------------
	// FFE, étape 3 : détail d'un tournoi où un joueur suivi est engagé
	// ---------------------------------------------------------------------

	/** Appelle $f ; une erreur réseau donne null, le budget épuisé remonte. */
	private function ou_null( $f ) {
		try {
			return $f();
		} catch ( Suivi_Budget_Epuise $e ) {
			throw $e;
		} catch ( Exception $e ) {
			return null;
		}
	}

	/**
	 * Toutes les vues ne sont pas publiées par tous les organisateurs : on sonde,
	 * une page absente donnant null. Lève Suivi_Budget_Epuise si le budget
	 * tombe en cours de route (le détail incomplet n'est alors pas retenu).
	 */
	private function detail_tournoi( $t, &$erreurs ) {
		$ref = $t['ref'];
		$ffe = $this->ffe;
		$cl  = $this->ou_null( function () use ( $ffe, $ref ) { return $ffe->classement( $ref ); } );
		$gab = $this->ou_null( function () use ( $ffe, $ref ) { return $ffe->grille( $ref ); } );
		$ga  = ( $gab && count( $gab['joueurs'] ) ) ? $gab : null;
		// Les tournois fermés (toutes rondes) publient une grille Berger à la place.
		$berger = $ga ? null : $this->ou_null( function () use ( $ffe, $ref ) { return $ffe->grille_berger( $ref ); } );

		$rj = (int) self::premier( $ga ? $ga['ronde'] : null, $cl ? $cl['ronde'] : null, 0 );

		$lire = function ( $n ) use ( $ffe, $ref, &$erreurs ) {
			try {
				return $ffe->ronde( $ref, $n );
			} catch ( Suivi_Budget_Epuise $e ) {
				throw $e;
			} catch ( Exception $e ) {
				$erreurs[] = "Ronde $ref/$n : " . $e->getMessage();
				return null;
			}
		};

		// La ronde suivante, si elle est déjà appariée, est celle qui se joue.
		$nb   = ! empty( $t['nbRondes'] ) ? $t['nbRondes'] : INF;
		$live = $rj < $nb ? $lire( $rj + 1 ) : null;
		if ( ! ( $live && count( $live['parties'] ) ) && $rj > 0 ) {
			$live = $lire( $rj );
		}

		// Sans grille américaine, on rejoue les pages de ronde pour reconstituer
		// l'historique : la Berger donne les adversaires, pas l'ordre des rondes.
		$pages = null;
		if ( ! $ga && $rj > 0 ) {
			$pages = array();
			for ( $i = 1; $i <= $rj; $i++ ) {
				$p = ( $live && $live['numero'] === $i ) ? $live : $lire( $i );
				if ( $p && count( $p['parties'] ) ) {
					$pages[] = $p;
				}
			}
		}

		return array(
			'classement'   => $cl,
			'grille'       => $ga,
			'berger'       => $berger,
			'rondeJouee'   => $rj,
			'rondeLive'    => ( $live && count( $live['parties'] ) ) ? $live : null,
			'rondesDetail' => $pages,
		);
	}

	/**
	 * S'assure que le détail d'un tournoi concerné est à jour : relu à chaque
	 * passage s'il n'est pas fini, au plus une fois par jour sinon.
	 */
	private function assurer_detail( $ref, &$cache, &$erreurs ) {
		if ( isset( $this->lus[ $ref ] ) || $this->budget_atteint ) {
			return;
		}
		$t      = self::tournoi( $cache, $ref );
		$cached = self::v( $cache['details'], $ref );
		$age    = $cached ? Suivi_Horloge::ts() - $cached['luA'] : PHP_INT_MAX;
		if ( $age < self::TTL_DIRECT || ( self::fini( $t ) && $age < self::TTL_DETAIL_FINI ) ) {
			return;
		}
		try {
			$cache['details'][ $ref ] = $this->detail_tournoi( $t, $erreurs ) + array( 'luA' => Suivi_Horloge::ts() );
			$this->lus[ $ref ]       = true;
		} catch ( Suivi_Budget_Epuise $e ) {
			// Ancien détail conservé ; relu au prochain passage.
			unset( $e );
		}
	}

	// ---------------------------------------------------------------------
	// FFE : dérivation du parcours, une fonction par forme de publication
	// ---------------------------------------------------------------------

	/** Grille américaine : la forme la plus riche, adversaires résolus par place. */
	private static function rondes_depuis_grille( $detail, $en_grille ) {
		if ( ! $en_grille || empty( $en_grille['rondes'] ) ) {
			return null;
		}
		$out = array();
		foreach ( $en_grille['rondes'] as $i => $r ) {
			$adv = null;
			if ( null !== $r['adversaire'] ) {
				foreach ( $detail['grille']['joueurs'] as $j ) {
					if ( null !== $j['place'] && $j['place'] == $r['adversaire'] ) {
						$adv = $j;
						break;
					}
				}
			}
			$out[] = array(
				'numero'     => $i + 1,
				'resultat'   => $r['resultat'],
				'couleur'    => $r['couleur'],
				'adversaire' => $adv ? array( 'nom' => $adv['nom'], 'elo' => $adv['elo'] ) : null,
			);
		}
		return $out;
	}

	/** Pages de ronde individuelles : reconstitution quand la grille manque. */
	private static function rondes_depuis_pages( $detail, $cible ) {
		if ( empty( $detail['rondesDetail'] ) ) {
			return null;
		}
		$lignes = array();
		foreach ( $detail['rondesDetail'] as $page ) {
			$p = null;
			foreach ( $page['parties'] as $x ) {
				if ( Suivi_FFE::norm_name( $x['blancs']['nom'] ) === $cible || Suivi_FFE::norm_name( $x['noirs']['nom'] ) === $cible ) {
					$p = $x;
					break;
				}
			}
			if ( ! $p || $p['enCours'] ) {
				continue;
			}
			$blanc = Suivi_FFE::norm_name( $p['blancs']['nom'] ) === $cible;
			$parts = array_map( 'trim', explode( '-', (string) $p['resultat'] ) );
			$mien  = $blanc ? $parts[0] : ( isset( $parts[1] ) ? $parts[1] : '' );
			$lignes[] = array(
				'numero'     => $page['numero'],
				'resultat'   => '1' === $mien ? 'gagne' : ( preg_match( '/^(0|F)$/i', $mien ) ? 'perdu' : ( '' !== $mien ? 'nulle' : null ) ),
				'couleur'    => $blanc ? 'blancs' : 'noirs',
				'adversaire' => $blanc ? $p['noirs'] : $p['blancs'],
			);
		}
		return $lignes ? $lignes : null;
	}

	/** Grille Berger : adversaires et résultats, mais ni ordre ni couleurs. */
	private static function rondes_depuis_berger( $en_berger ) {
		$out = array();
		foreach ( $en_berger ? $en_berger['resultats'] : array() as $r ) {
			$out[] = array(
				'numero'     => null,
				'resultat'   => $r['resultat'],
				'couleur'    => null,
				'adversaire' => isset( $r['adversaire'] ) ? $r['adversaire'] : null,
			);
		}
		return $out;
	}

	// ---------------------------------------------------------------------
	// FFE : assemblage d'un engagement
	// ---------------------------------------------------------------------

	private static function liens_ffe( $t, $detail ) {
		$liens = array();
		if ( $detail['grille'] ) {
			$liens[] = array( 'cle' => 'grille', 'href' => Suivi_FFE::url_resultats( $t['ref'], 'Ga' ), 'type' => 'américaine' );
		} elseif ( $detail['berger'] ) {
			$liens[] = array( 'cle' => 'grille', 'href' => Suivi_FFE::url_resultats( $t['ref'], 'Berger' ), 'type' => 'Berger' );
		}
		if ( $detail['classement'] ) {
			$liens[] = array( 'cle' => 'classement', 'href' => Suivi_FFE::url_resultats( $t['ref'], 'Cl' ) );
		}
		if ( $detail['rondeLive'] ) {
			$n       = $detail['rondeLive']['numero'];
			$liens[] = array( 'cle' => 'ronde', 'href' => Suivi_FFE::url_resultats( $t['ref'], sprintf( '%02d', $n ) ), 'ronde' => $n );
		}
		$liens[] = array( 'cle' => 'participants', 'href' => Suivi_FFE::url_resultats( $t['ref'], 'Ls' ) );
		$liens[] = array( 'cle' => 'fiche', 'href' => 'https://www.echecs.asso.fr/FicheTournoi.aspx?Ref=' . $t['ref'] );
		return $liens;
	}

	/** État d'un joueur dans un tournoi FFE, ou null s'il n'y est pas. */
	private static function engagement_ffe( $joueur, $t, $detail, $liste ) {
		// La liste des participants donne club et catégorie : un homonyme
		// d'un autre club et d'une autre catégorie n'est pas notre joueur, même
		// si la grille (sans club) porte le même nom.
		if ( $liste && Suivi_Appariement::seulement_homonymes( $joueur, $liste ) ) {
			return null;
		}
		$en_liste  = Suivi_Appariement::trouver_joueur( $joueur, $liste );
		$en_cl     = $detail['classement'] ? Suivi_Appariement::trouver_joueur( $joueur, $detail['classement']['joueurs'] ) : null;
		$en_ga     = $detail['grille'] ? Suivi_Appariement::trouver_joueur( $joueur, $detail['grille']['joueurs'] ) : null;
		$en_berger = $detail['berger'] ? Suivi_Appariement::trouver_joueur( $joueur, $detail['berger']['joueurs'] ) : null;
		if ( ! $en_liste && ! $en_cl && ! $en_ga && ! $en_berger ) {
			return null;
		}

		$src      = $en_cl ? $en_cl : ( $en_ga ? $en_ga : ( $en_liste ? $en_liste : $en_berger ) );
		$nom_papi = $src['nom'];
		$cible    = Suivi_FFE::norm_name( $nom_papi );

		$rondes = self::rondes_depuis_grille( $detail, $en_ga );
		if ( null === $rondes ) {
			$rondes = self::rondes_depuis_pages( $detail, $cible );
		}
		if ( null === $rondes ) {
			$rondes = self::rondes_depuis_berger( $en_berger );
		}

		// Partie du moment : le joueur dans la ronde appariée la plus récente.
		$en_attente = null;
		$live       = $detail['rondeLive'];
		if ( $live ) {
			foreach ( $live['parties'] as $p ) {
				$blanc = Suivi_FFE::norm_name( $p['blancs']['nom'] ) === $cible;
				if ( $blanc || Suivi_FFE::norm_name( $p['noirs']['nom'] ) === $cible ) {
					$en_attente = array(
						'ronde'           => $live['numero'],
						'echiquier'       => $p['echiquier'],
						'couleur'         => $blanc ? 'blancs' : 'noirs',
						'adversaire'      => $blanc ? $p['noirs'] : $p['blancs'],
						'resultat'        => $p['enCours'] ? null : $p['resultat'],
						'appariementSeul' => $live['appariementSeul'],
					);
					break;
				}
			}
		}

		// Avant la ronde 1, la page de classement donne l'ordre initial par Elo :
		// ce n'est pas une position sportive, on ne l'expose pas.
		$commence = $detail['rondeJouee'] > 0;
		$p        = function ( $x, $k ) {
			return $x ? self::v( $x, $k ) : null;
		};

		return Suivi_Engagement::construire(
			array(
				'source'     => 'ffe',
				'joueurId'   => $joueur['id'],
				'nomPapi'    => $nom_papi,
				'tournoi'    => array(
					'ref'       => (string) $t['ref'],
					'nom'       => self::v( $t, 'nom' ),
					'ville'     => self::v( $t, 'ville' ),
					'dept'      => self::v( $t, 'dept' ),
					'lieu'      => self::v( $t, 'lieu' ),
					'dateDebut' => self::v( $t, 'dateDebut' ),
					'dateFin'   => self::v( $t, 'dateFin' ),
					'cadence'   => self::v( $t, 'cadence' ),
					'nbRondes'  => self::v( $t, 'nbRondes' ),
					'arbitre'   => self::v( $t, 'arbitre' ),
				),
				'liens'      => self::liens_ffe( $t, $detail ),
				'rondes'     => $rondes,
				'enAttente'  => $en_attente,
				'rondeJouee' => $detail['rondeJouee'],
				'place'      => $commence ? self::premier( $p( $en_cl, 'place' ), $p( $en_ga, 'place' ) ) : null,
				'points'     => $commence ? self::premier( $p( $en_cl, 'points' ), $p( $en_ga, 'points' ), $p( $en_berger, 'points' ) ) : null,
				'nbJoueurs'  => count( $detail['classement'] ? $detail['classement']['joueurs'] : (array) $liste ),
				'eloTournoi' => self::premier( $p( $en_liste, 'elo' ), $p( $en_cl, 'elo' ) ),
				'club'       => self::premier( $p( $en_liste, 'club' ), $p( $en_cl, 'club' ) ),
				'perfSource' => ! empty( $en_ga['perfFFE'] ) ? $en_ga['perfFFE'] : null,
			)
		);
	}

	// ---------------------------------------------------------------------
	// Rafraîchissement
	// ---------------------------------------------------------------------

	/**
	 * Un passage de suivi. Sans `budget_s`, prend le budget de la config
	 * (`budgetSecondes`) ; 0 = sans limite.
	 *
	 * @return array Document d'état enregistré.
	 */
	public function rafraichir( $options = array() ) {
		$debut_passage        = microtime( true );
		$cfg                  = $this->config();
		$budget               = isset( $options['budget_s'] ) ? $options['budget_s'] : $cfg['budgetSecondes'];
		$this->echeance       = $budget ? $debut_passage + $budget : null;
		$this->fin_passage    = $this->echeance;
		$this->budget_atteint = false;
		$cr_actif             = false !== self::v( $cfg, 'chessResultsActif', true );
		$echeance_passage     = $this->echeance;
		if ( $cr_actif && $this->echeance ) {
			$memo_cr  = $this->store->get( 'chessresults' );
			$a_cherch = false;
			foreach ( $this->store->get( 'joueurs' )['joueurs'] as $j ) {
				if ( ! empty( $j['fideId'] ) && ! isset( $memo_cr['parJoueur'][ $j['id'] ] ) ) {
					$a_cherch = true;
					break;
				}
			}
			$part_ffe       = $a_cherch ? self::PART_FFE_RATTRAPAGE : self::PART_FFE;
			$this->echeance = $debut_passage + $part_ffe * $budget;
		}
		$this->lus            = array();

		$db      = $this->store->get( 'joueurs' );
		$cache   = $this->store->get( 'cache' );
		$st      = $this->store->get( 'etat' );
		$jl      = $this->store->get( 'journal' );
		$archive = $this->store->get( 'archive' );
		$erreurs = array();

		if ( ! $db['joueurs'] ) {
			$st['suivi']                   = array();
			$st['dernierRafraichissement'] = Suivi_Horloge::iso();
			$st['erreurs']                 = array();
			$this->store->set( 'etat', $st );
			$this->echeance = null;
			$this->fin_passage = null;
			return $st;
		}

		try {
			if ( ! isset( $cache['clubs'] ) ) {
				$cache['clubs'] = array(); // lectures de listes de club en cours (reprise)
			}
			Suivi_Joueurs::maj_elo( $db['joueurs'], $this->ffe, ! empty( $options['forceElo'] ), $erreurs, $cache['clubs'] );
		} catch ( Suivi_Budget_Epuise $e ) {
			unset( $e );
		}

		$today       = Suivi_Horloge::today();
		$debut       = Suivi_Horloge::shift( $today, -$cfg['joursAvant'] );
		$fin_fenetre = Suivi_Horloge::shift( $today, $cfg['joursApres'] );

		// 0. Le direct chess-results aussi, dès le début : tournois en cours déjà
		// trouvés (championnat d'Europe jeunes…). Placé après la FFE, il était
		// affamé quand une page FFE lente faisait déborder la part de la FFE.
		if ( $cr_actif ) {
			$memoire_cr0 = $this->store->get( 'chessresults' );
			if ( ! isset( $memoire_cr0['fiches'] ) ) {
				$memoire_cr0['fiches'] = array();
			}
			$en_cours = array();
			foreach ( $db['joueurs'] as $j ) {
				$memo = empty( $j['fideId'] ) ? null : self::v( $memoire_cr0['parJoueur'], $j['id'] );
				foreach ( $memo ? $memo['tournois'] : array() as $entree ) {
					if ( ! self::entree_ignoree( $entree ) && ! empty( $entree['dateFin'] ) && strcmp( $entree['dateFin'], $today ) >= 0 ) {
						$en_cours[] = $entree;
					}
				}
			}
			if ( $en_cours ) {
				$this->lire_fiches_cr( $en_cours, $memoire_cr0, $erreurs, $this->echeance ? $debut_passage + 0.25 * $budget : null );
				$this->store->set( 'chessresults', $memoire_cr0 );
			}
			// La part de la FFE se calcule sur ce qui reste après ce direct : prélevé
			// sur elle, il ne lui laissait qu'un lot de fiches et jamais de participants.
			if ( $this->echeance ) {
				$this->budget_atteint = false;
				$maintenant           = microtime( true );
				$this->echeance       = $maintenant + $part_ffe * max( 0, $this->fin_passage - $maintenant );
			}
		}

		// 1. Le direct d'abord : tournois en cours déjà connus comme concernés.
		// Plafonné à 60 % du budget, pour que chaque passage fasse aussi
		// avancer la découverte (sinon un budget serré l'affamerait).
		$fin_direct = $this->echeance ? $debut_passage + 0.6 * $budget : null;
		$precedents = array();
		foreach ( (array) $cache['concernes'] as $ref ) {
			$t = self::tournoi( $cache, $ref );
			if ( self::dans_fenetre( $t, $debut, $fin_fenetre ) ) {
				$precedents[] = (string) $ref;
				if ( ! self::fini( $t ) && ( null === $fin_direct || microtime( true ) < $fin_direct ) ) {
					$this->assurer_detail( $ref, $cache, $erreurs );
				}
			}
		}

		// 2. Découverte : listes des mois, fiches, participants.
		$refs      = $this->recenser( $cfg, $cache, $erreurs );
		$concernes = $this->croiser( $refs, $db['joueurs'], $cfg, $cache, $erreurs );
		$this->lire_fiches( $cache, $erreurs ); // sous budget : avec le temps laissé par les participants
		if ( $this->budget_atteint ) {
			// Découverte incomplète : on ne perd pas ce qu'on savait déjà.
			$concernes = array_values( array_unique( array_merge( $precedents, $concernes ) ) );
		}
		$cache['concernes'] = $concernes;

		// 3. Détails des tournois concernés.
		foreach ( $concernes as $ref ) {
			$this->assurer_detail( $ref, $cache, $erreurs );
		}

		// 4. État : reconstruit avec tout ce qui est en cache, sans réseau.
		$suivi = array();
		foreach ( $concernes as $ref ) {
			if ( empty( $cache['details'][ $ref ] ) ) {
				continue;
			}
			$t     = self::tournoi( $cache, $ref );
			$liste = isset( $cache['participants'][ $ref ] ) ? $cache['participants'][ $ref ]['joueurs'] : array();
			foreach ( $db['joueurs'] as $joueur ) {
				$e = self::engagement_ffe( $joueur, $t, $cache['details'][ $ref ], $liste );
				if ( $e ) {
					$suivi[] = $e;
				}
			}
		}

		// 5. chess-results couvre les tournois hors homologation française.
		// Il reprend le reste du budget (au moins 1 - PART_FFE).
		$ffe_incomplet        = $this->budget_atteint;
		$this->echeance       = $echeance_passage;
		$this->budget_atteint = false;
		$memoire_cr           = null;
		if ( $cr_actif ) {
			try {
				Suivi_Joueurs::maj_fide_ids( $db['joueurs'], $this->ffe, $erreurs );
			} catch ( Suivi_Budget_Epuise $e ) {
				unset( $e );
			}
			$memoire_cr = $this->store->get( 'chessresults' );
			$suivi      = array_merge( $suivi, $this->completer_par_chess_results( $db['joueurs'], $suivi, $cfg, $memoire_cr, $erreurs ) );
		}

		// Engagements masqués à la main depuis l'admin : ni affichés, ni annoncés, ni archivés.
		$masques = $this->store->get( 'masques' );
		if ( $masques['liste'] ) {
			$suivi = array_values(
				array_filter(
					$suivi,
					function ( $s ) use ( $masques ) {
						return ! isset( $masques['liste'][ $s['tournoi']['ref'] . '|' . $s['joueurId'] ] );
					}
				)
			);
		}

		// Le plus chaud d'abord : parties en cours, puis tournois récents.
		$rang = array( 'en_cours' => 0, 'a_venir' => 1, 'termine' => 2 );
		usort(
			$suivi,
			function ( $a, $b ) use ( $rang ) {
				$ea = ! empty( $a['partieEnCours']['enCours'] ) ? 1 : 0;
				$eb = ! empty( $b['partieEnCours']['enCours'] ) ? 1 : 0;
				if ( $eb !== $ea ) {
					return $eb - $ea;
				}
				if ( $rang[ $a['statut'] ] !== $rang[ $b['statut'] ] ) {
					return $rang[ $a['statut'] ] - $rang[ $b['statut'] ];
				}
				return strcmp( (string) self::v( $b['tournoi'], 'dateDebut', '' ), (string) self::v( $a['tournoi'], 'dateDebut', '' ) );
			}
		);

		$nouveaux = Suivi_Journal::maj( $jl, $suivi, $db['joueurs'] );
		Suivi_Archive::archiver( $archive, $suivi );

		$st['suivi']                   = $suivi;
		$st['dernierRafraichissement'] = Suivi_Horloge::iso();
		$st['dernierScan']             = array(
			'tournoisExamines'  => count( $refs ),
			'dureeMs'           => (int) round( ( microtime( true ) - $debut_passage ) * 1000 ),
			'nouveauxResultats' => $nouveaux,
		);
		$st['erreurs']     = array_slice( $erreurs, 0, 20 );
		$st['scanComplet'] = ! $ffe_incomplet && ! $this->budget_atteint;

		$this->store->set( 'joueurs', $db );
		$this->store->set( 'cache', $cache );
		$this->store->set( 'etat', $st );
		$this->store->set( 'journal', $jl );
		$this->store->set( 'archive', $archive );
		if ( null !== $memoire_cr ) {
			$this->store->set( 'chessresults', $memoire_cr );
		}
		$this->echeance = null;
		$this->fin_passage = null;
		return $st;
	}

	// ---------------------------------------------------------------------
	// chess-results : les tournois hors homologation française
	// ---------------------------------------------------------------------

	/** Vues d'agrégation du site, qui ne sont pas des épreuves. */
	const VUE_AGREGEE = '/\b(full list|all participants|all groups)\b/i';

	/**
	 * Fiche visiblement fausse : un organisateur a inscrit le joueur pour
	 * tester (vu le 2026-11-03 : Praggnanandhaa, GM, dans un festival « Juventud
	 * … Femenino »). La catégorie FFE (« SenM », « MinF »…) donne le sexe et la
	 * tranche d'âge : un homme dans un tournoi féminin, ou un adulte dans un
	 * tournoi jeunes, est écarté. Sans catégorie connue, rien n'est écarté.
	 * Pas de règle inverse : une joueuse dans un tournoi masculin ou open est
	 * normal (ex. Anna Shukhman aux championnats de Russie masculins, confirmé
	 * par Mathilde le 2026-11-04).
	 * Écart volontaire avec l'original, qui affichait ces fiches.
	 */
	public static function fiche_incoherente( $joueur, $nom_tournoi ) {
		$cat = isset( $joueur['cat'] ) ? (string) $joueur['cat'] : '';
		if ( ! preg_match( '/^([A-Za-z]{3})([MF])$/', $cat, $m ) ) {
			return false;
		}
		$nom = (string) $nom_tournoi;
		if ( 'M' === $m[2] && preg_match( '/\b(f[eé]minin[es]*|femenin[oa]s?|femmes?|women|woman|ladies|girls?|damen|m[aä]dchen)\b/iu', $nom ) ) {
			return true;
		}
		$adulte = in_array( strtolower( $m[1] ), array( 'sen', 'sep', 'vet' ), true );
		return $adulte && (bool) preg_match( '/\b(u ?\d{1,2}|juventud|youth|jeunes?|juniors?|kids|enfants|cadets?|minimes|benjamins|pupilles|poussins|scolaires?)\b/iu', $nom );
	}

	/** Le site héberge des tournois de test et des vues d'agrégation. */
	private static function entree_ignoree( $entree ) {
		return preg_match( '/^TEST\b/i', $entree['nom'] ) || preg_match( self::VUE_AGREGEE, $entree['nom'] ) || Suivi_Noms::de_test( $entree['nom'] );
	}

	private static function engagement_chess_results( $joueur, $entree, $fiche ) {
		// La partie du moment est la première ronde sans résultat après la
		// dernière jouée. Les tournois toutes-rondes publient d'avance les
		// appariements de toutes les rondes : celles d'après ne sont pas jouées
		// (ni « ? » dans le parcours, ni « ronde 11 en cours »).
		$toutes      = $fiche['rondes'];
		$der_jouee   = -1;
		foreach ( $toutes as $k => $r ) {
			if ( $r['resultat'] ) {
				$der_jouee = $k;
			}
		}
		$attente = isset( $toutes[ $der_jouee + 1 ] ) ? $toutes[ $der_jouee + 1 ] : null;
		$passees = array_slice( $toutes, 0, $der_jouee + 1 );

		$rondes = array();
		foreach ( $passees as $r ) {
			$rondes[] = array(
				'numero'     => $r['numero'],
				'resultat'   => $r['resultat'],
				'couleur'    => $r['couleur'],
				'adversaire' => ! empty( $r['adversaire']['nom'] ) ? array( 'nom' => $r['adversaire']['nom'], 'elo' => $r['adversaire']['elo'] ) : null,
			);
		}
		$liens = array(
			array( 'cle' => 'joueur', 'href' => $fiche['url'] ),
			array( 'cle' => 'fiche', 'href' => $fiche['urlTournoi'] ),
		);
		if ( $attente ) {
			$liens[] = array( 'cle' => 'ronde', 'href' => $fiche['url'], 'ronde' => $attente['numero'] );
		}
		$jouees = 0;
		foreach ( $rondes as $r ) {
			if ( $r['resultat'] ) {
				$jouees++;
			}
		}

		return Suivi_Engagement::construire(
			array(
				'source'     => 'chess-results',
				'joueurId'   => $joueur['id'],
				'nomPapi'    => '' !== $fiche['nom'] ? $fiche['nom'] : $joueur['nomComplet'],
				'tournoi'    => array(
					'ref'      => 'cr' . $entree['tnr'],
					'nom'      => '' !== $fiche['tournoi'] ? $fiche['tournoi'] : $entree['nom'],
					'dateDebut' => self::v( $fiche, 'dateDebut' ),
					// La liste de recherche a parfois une date de fin vide : celle des détails du tournoi prend le relais.
					'dateFin'  => ! empty( $entree['dateFin'] ) ? $entree['dateFin'] : self::v( $fiche, 'dateFinTournoi' ),
					'nbRondes' => self::v( $entree, 'nbRondes' ),
					'misAJour' => $fiche['misAJour'],
				),
				'liens'      => $liens,
				'rondes'     => $rondes,
				'enAttente'  => $attente
					? array(
						'ronde'      => $attente['numero'],
						'echiquier'  => $attente['echiquier'],
						'couleur'    => $attente['couleur'],
						'adversaire' => array( 'nom' => $attente['adversaire']['nom'], 'elo' => $attente['adversaire']['elo'] ),
					)
					: null,
				'rondeJouee' => $jouees,
				'place'      => self::premier( $fiche['place'], self::v( $entree, 'rang' ) ),
				'points'     => $fiche['points'],
				'nbJoueurs'  => self::v( $entree, 'nbJoueurs' ),
				'eloTournoi' => $fiche['elo'],
				'club'       => $fiche['club'],
				'perfSource' => $fiche['performance'] ? $fiche['performance'] : null,
				// Le titre FIDE sert au coefficient K de l'écran Elo : un maître
				// garde K=10 même sous 2400. La FFE ne le publie pas, chess-results si.
				'extra'      => array( 'variationFide' => $fiche['variationFide'], 'titre' => $fiche['titre'] ),
			)
		);
	}

	/**
	 * Fiche chess-results d'un joueur dans un tournoi, depuis le cache si elle
	 * est assez fraîche : relue à chaque passage tant que le tournoi n'est pas
	 * fini, une fois par jour ensuite. Rend null si rien n'est lisible.
	 */
	private static function cle_cr( $entree ) {
		return $entree['tnr'] . '|' . $entree['snr'];
	}

	/** La fiche doit-elle être (re)lue ? Tournoi en cours : à chaque passage ; fini : une fois par jour. */
	private function fiche_cr_a_lire( $entree, $memoire ) {
		$cle    = self::cle_cr( $entree );
		$cached = self::v( $memoire['fiches'], $cle );
		$fini   = ! empty( $entree['dateFin'] ) && strcmp( $entree['dateFin'], Suivi_Horloge::today() ) < 0;
		$age     = isset( $cached['luA'] ) ? Suivi_Horloge::ts() - $cached['luA'] : PHP_INT_MAX;
		$fraiche = $age < self::TTL_DIRECT || ( $fini && $age < self::TTL_DETAIL_FINI );
		return ! ( $fraiche || isset( $this->lus[ "cr$cle" ] ) || self::echec_recent( $cached ) );
	}

	/**
	 * Lit les fiches chess-results demandées, 2 à la fois, jusqu'à $fin
	 * (microtime) ou au budget. Une fiche en panne garde sa dernière version
	 * (l'original écartait le tournoi pour ce passage).
	 */
	private function lire_fiches_cr( $entrees, &$memoire, &$erreurs, $fin = null ) {
		$items = array();
		foreach ( $entrees as $entree ) {
			if ( $this->fiche_cr_a_lire( $entree, $memoire ) ) {
				$items[ self::cle_cr( $entree ) ] = array( $entree['tnr'], $entree['snr'] );
			}
		}
		foreach ( array_chunk( $items, Suivi_ChessResults::PARALLELE, true ) as $lot ) {
			if ( $this->budget_atteint || ( null !== $fin && microtime( true ) >= $fin ) ) {
				break;
			}
			foreach ( $this->cr->fiches_par_tournoi( $lot ) as $cle => $f ) {
				$cached = self::v( $memoire['fiches'], $cle );
				if ( $f instanceof Throwable ) {
					$erreurs[]                           = 'chess-results tnr' . $lot[ $cle ][0] . ' : ' . $f->getMessage();
					$memoire['fiches'][ $cle ]           = is_array( $cached ) ? $cached : array( 'fiche' => null );
					$memoire['fiches'][ $cle ]['echecA'] = Suivi_Horloge::ts();
				} else {
					$memoire['fiches'][ $cle ] = array( 'fiche' => $f, 'luA' => Suivi_Horloge::ts() );
					$this->lus[ "cr$cle" ]     = true;
				}
			}
		}
	}

	/**
	 * Engagements vus par chess-results et absents du côté FFE. La découverte
	 * (une recherche par joueur) est mise en cache, elle bouge peu.
	 *
	 * @param array $memoire Document 'chessresults' (parJoueur, fiches), modifié sur place.
	 */
	private function completer_par_chess_results( $joueurs, $suivi_ffe, $cfg, &$memoire, &$erreurs ) {
		$today   = Suivi_Horloge::today();
		$du      = Suivi_Horloge::shift( $today, -$cfg['joursAvant'] );
		$au      = Suivi_Horloge::shift( $today, $cfg['joursApres'] );
		$ttl     = ( null !== self::v( $cfg, 'chessResultsTtlHeures' ) ? $cfg['chessResultsTtlHeures'] : 6 ) * 3600;
		$fenetre = "$du|$au";
		$now     = Suivi_Horloge::ts();
		if ( ! isset( $memoire['fiches'] ) ) {
			$memoire['fiches'] = array();
		}
		$ajouts    = array();
		$utilisees = array();

		// Le direct d'abord : les fiches des tournois non finis déjà connus sont
		// relues avant les recherches, plafonnées à 60 % du temps restant. Une
		// recherche (3 requêtes indivisibles) peut quand même ne pas tenir dans
		// le reste : elle est alors « en attente » et le passage suivant ramène
		// le direct à zéro pour la laisser aboutir (tour de rôle, sinon elle
		// serait coupée à chaque passage et recommencée sans fin).
		// Avec les lectures groupées, une recherche tient dans un passage : le
		// direct garde toujours une part (25 % si des recherches attendent).
		$part_direct         = empty( $memoire['rechercheEnAttente'] ) ? 0.6 : 0.25;
		$memoire['rechercheEnAttente'] = false;
		$t0         = microtime( true );
		$fin_direct = $this->echeance ? $t0 + $part_direct * max( 0, $this->echeance - $t0 ) : null;
		$direct     = array();
		foreach ( $joueurs as $joueur ) {
			$memo = empty( $joueur['fideId'] ) ? null : self::v( $memoire['parJoueur'], $joueur['id'] );
			foreach ( $memo ? $memo['tournois'] : array() as $entree ) {
				if ( ! self::entree_ignoree( $entree ) && ! empty( $entree['dateFin'] ) && strcmp( $entree['dateFin'], $today ) >= 0 ) {
					$direct[] = $entree;
				}
			}
		}
		$this->lire_fiches_cr( $direct, $memoire, $erreurs, $fin_direct );

		// Recherches à faire (2 à la fois).
		$demandes = array();
		foreach ( $joueurs as $joueur ) {
			if ( empty( $joueur['fideId'] ) ) {
				continue;
			}
			$memo   = self::v( $memoire['parJoueur'], $joueur['id'] );
			$perime = ! $memo || $memo['fenetre'] !== $fenetre || $now - $memo['a'] > $ttl;
			if ( $perime && ! self::echec_recent( $memo ) ) {
				$demandes[ $joueur['id'] ] = array( $joueur['fideId'], $du, $au );
			}
		}
		if ( $demandes ) {
			// Plafonnées à 60 % du temps restant : les fiches des tournois trouvés
			// (souvent en cours) doivent être lues dans le même passage. Sans
			// plafond, pendant le premier scan, les recherches prenaient tout et
			// aucune fiche n'était lue (Émilie Nègre, Benjamin Defromont : trouvés
			// mais jamais affichés).
			$t1     = microtime( true );
			$fin_r  = $this->echeance ? $t1 + 0.6 * max( 0, $this->echeance - $t1 ) : null;
			$faites = array();
			foreach ( array_chunk( $demandes, Suivi_ChessResults::PARALLELE, true ) as $lot ) {
				if ( $this->budget_atteint || ( null !== $fin_r && microtime( true ) >= $fin_r ) ) {
					break;
				}
				$faites += $this->cr->tournois_des_joueurs( $lot );
			}
			if ( count( $faites ) < count( $demandes ) ) {
				$memoire['rechercheEnAttente'] = true; // le reste en priorité au prochain passage
			}
			$noms = array();
			foreach ( $joueurs as $joueur ) {
				$noms[ $joueur['id'] ] = $joueur['nomComplet'];
			}
			foreach ( $faites as $id => $r ) {
				$memo = self::v( $memoire['parJoueur'], $id );
				if ( $r instanceof Throwable ) {
					$erreurs[]                             = "chess-results {$noms[ $id ]} : " . $r->getMessage();
					$memoire['parJoueur'][ $id ]           = $memo ? $memo : array( 'tournois' => array(), 'a' => 0, 'fenetre' => '' );
					$memoire['parJoueur'][ $id ]['echecA'] = $now;
				} else {
					$memoire['parJoueur'][ $id ] = array( 'tournois' => $r, 'a' => $now, 'fenetre' => $fenetre );
				}
			}
		}

		// Fiches de tous les tournois retenus (lues par lots), puis assemblage sans réseau.
		$a_lire = array();
		foreach ( $joueurs as $joueur ) {
			$memo = empty( $joueur['fideId'] ) ? null : self::v( $memoire['parJoueur'], $joueur['id'] );
			foreach ( $memo ? $memo['tournois'] : array() as $entree ) {
				if ( ! self::entree_ignoree( $entree ) ) {
					$a_lire[] = $entree;
				}
			}
		}
		$this->lire_fiches_cr( $a_lire, $memoire, $erreurs );

		foreach ( $joueurs as $joueur ) {
			if ( empty( $joueur['fideId'] ) ) {
				continue;
			}
			$id       = $joueur['id'];
			$memo     = self::v( $memoire['parJoueur'], $id );
			$tournois = $memo ? $memo['tournois'] : array();

			$siens = array();
			foreach ( $suivi_ffe as $s ) {
				if ( $s['joueurId'] === $id ) {
					$siens[] = $s;
				}
			}
			$du_joueur = array();
			foreach ( $tournois as $entree ) {
				if ( self::entree_ignoree( $entree ) ) {
					continue;
				}
				$utilisees[ self::cle_cr( $entree ) ] = true;
				$fiche = self::v( self::v( $memoire['fiches'], self::cle_cr( $entree ) ), 'fiche' );
				if ( ! $fiche ) {
					continue;
				}
				// La recherche tronque les noms à trente caractères : on ne compare
				// avec la FFE qu'une fois le nom complet connu.
				$complet        = $entree;
				$complet['nom'] = '' !== $fiche['tournoi'] ? $fiche['tournoi'] : $entree['nom'];
				if ( ! empty( $fiche['test'] ) || preg_match( self::VUE_AGREGEE, $complet['nom'] ) || Suivi_Noms::de_test( $complet['nom'] ) || self::fiche_incoherente( $joueur, $complet['nom'] )
					|| Suivi_Appariement::est_doublon( $complet, $siens ) ) {
					continue;
				}
				$e = self::engagement_chess_results( $joueur, $complet, $fiche );
				/* Les grands événements ont un tournoi-chapeau et des groupes ; la
				   fiche du chapeau n'a ni rondes ni points. Un engagement fini sans
				   aucune partie lisible est cette coquille : on l'écarte. Un tournoi
				   commencé aujourd'hui, sans ronde encore jouée, passe au filtre suivant. */
				$vide = ! $e['rondes'] && empty( $e['points'] ) && empty( $e['partieEnCours'] );
				if ( $vide && ( 'termine' === $e['statut'] || ( empty( $e['tournoi']['dateDebut'] ) && empty( $e['tournoi']['dateFin'] ) ) ) ) {
					continue;
				}
				$du_joueur[] = $e;
			}

			/* Pendant qu'un événement multi-groupes se joue, la page-chapeau passe
			   le filtre précédent (« en cours » ou « à venir », zéro ronde). On la
			   démasque : elle finit le même jour que le groupe qui porte le parcours
			   (ou sa première partie appariée, en ronde 1) et réunit PLUS de
			   participants que lui. */
			foreach ( $du_joueur as $k => $e ) {
				if ( $e['rondes'] || ! empty( $e['points'] ) || ! empty( $e['partieEnCours'] ) ) {
					$ajouts[] = $e;
					continue;
				}
				$chapeau = false;
				foreach ( $du_joueur as $g => $groupe ) {
					if ( $g !== $k && ( $groupe['rondes'] || ! empty( $groupe['partieEnCours'] ) )
						&& ! empty( $groupe['tournoi']['dateFin'] ) && $groupe['tournoi']['dateFin'] === self::v( $e['tournoi'], 'dateFin' )
						&& $e['nbJoueurs'] && $groupe['nbJoueurs'] && $e['nbJoueurs'] > $groupe['nbJoueurs']
						&& Suivi_Appariement::est_doublon( $e['tournoi'], array( $groupe ) ) ) {
						$chapeau = true;
						break;
					}
				}
				if ( ! $chapeau ) {
					$ajouts[] = $e;
				}
			}
		}

		// Les fiches qui ne servent plus (tournoi sorti de la fenêtre, joueur retiré) sont oubliées.
		$memoire['fiches'] = array_intersect_key( $memoire['fiches'], $utilisees );
		return $ajouts;
	}

	/**
	 * Avancement du premier scan, sans réseau (pour la barre de progression du
	 * bouton « scan complet ») : ce qui n'a JAMAIS été lu. Les relectures
	 * périodiques n'y comptent pas, la barre ne recule donc pas.
	 *
	 * @return array fait, total, detail (mois, fiches, participants, chessResults), scanComplet
	 */
	public function progression() {
		$cfg   = $this->config();
		$cache = $this->store->get( 'cache' );
		$db    = $this->store->get( 'joueurs' );
		$today = Suivi_Horloge::today();
		$debut = Suivi_Horloge::shift( $today, -$cfg['joursAvant'] );
		$fin   = Suivi_Horloge::shift( $today, $cfg['joursApres'] );
		$borne = Suivi_Horloge::shift( $debut, -14 );

		$d = array();
		$mois = self::mois_a_scanner( $cfg['joursAvant'], $cfg['joursApres'] );
		$lus  = 0;
		foreach ( $mois as $mm ) {
			$c    = self::v( $cache['mois'], $mm['annee'] . '-' . $mm['mois'] );
			$lus += ( isset( $c['a'] ) || isset( $c['echecA'] ) ) ? 1 : 0;
		}
		$d['mois'] = array( $lus, count( $mois ) );

		$f = array( 0, 0 );
		$p = array( 0, 0 );
		foreach ( array_keys( $cache['tournois'] ) as $ref ) {
			$t = self::tournoi( $cache, $ref );
			if ( empty( $t['dateDebut'] ) || strcmp( $t['dateDebut'], $borne ) < 0 || strcmp( $t['dateDebut'], $fin ) > 0 ) {
				continue;
			}
			$fiche = self::v( $cache['fiches'], $ref );
			$f[1]++;
			$f[0] += ( isset( $fiche['lueA'] ) || isset( $fiche['echecA'] ) ) ? 1 : 0;
			if ( self::dans_fenetre( $t, $debut, $fin ) ) {
				$p[1]++;
				$p[0] += isset( $cache['participants'][ $ref ] ) ? 1 : 0;
			}
		}
		$d['fiches']       = $f;
		$d['participants'] = $p;

		$cr = array( 0, 0 );
		if ( false !== self::v( $cfg, 'chessResultsActif', true ) ) {
			$memoire = $this->store->get( 'chessresults' );
			foreach ( $db['joueurs'] as $j ) {
				if ( ! empty( $j['fideId'] ) ) {
					$cr[1]++;
					$cr[0] += isset( $memoire['parJoueur'][ $j['id'] ] ) ? 1 : 0;
				}
			}
		}
		$d['chessResults'] = $cr;

		$fait  = 0;
		$total = 0;
		foreach ( $d as $x ) {
			$fait  += $x[0];
			$total += $x[1];
		}
		$st = $this->store->get( 'etat' );
		return array(
			'fait'        => $fait,
			'total'       => $total,
			'detail'      => $d,
			'scanComplet' => ! empty( $st['scanComplet'] ) && $fait === $total,
		);
	}

	/** Ce que l'affichage reçoit : joueurs (avec leur Elo en direct), suivi, fil. */
	public function etat() {
		$db  = $this->store->get( 'joueurs' );
		$st  = $this->store->get( 'etat' );
		$cfg = $this->config();
		$jl  = $this->store->get( 'journal' );

		$par_joueur = array();
		foreach ( $st['suivi'] as $s ) {
			$par_joueur[ $s['joueurId'] ][] = $s;
		}
		$joueurs = array();
		foreach ( $db['joueurs'] as $j ) {
			$joueurs[] = Suivi_Joueurs::joueur_public( $j ) + array(
				'direct' => Suivi_Elo::direct_joueur( $j, isset( $par_joueur[ $j['id'] ] ) ? $par_joueur[ $j['id'] ] : array() ),
			);
		}
		return array_merge(
			array( 'joueurs' => $joueurs ),
			$st,
			array(
				'evenements'              => array_slice( $jl['evenements'], 0, 150 ),
				'config'                  => $cfg,
				'rafraichissementEnCours' => false,
			)
		);
	}

	/** Bilan de saison d'un joueur : archive + tournois en cours. */
	public function bilan_joueur( $id ) {
		$st = $this->store->get( 'etat' );
		return Suivi_Archive::bilan( $this->store->get( 'archive' ), $id, $st['suivi'] );
	}

	// ---------------------------------------------------------------------
	// Gestion des joueurs suivis (ce que l'admin WordPress appellera)
	// ---------------------------------------------------------------------

	/**
	 * Ajoute un joueur, par code fédéral ou par nom (+ prénom).
	 *
	 * @param array $args codeFFE | nom, prenom, club
	 */
	/**
	 * Réglages, avec la date de début fixe (« depuis le 1er septembre ») convertie
	 * en jours avant aujourd'hui quand elle remonte plus loin que joursAvant.
	 */
	private function config() {
		$cfg    = $this->store->get( 'config' );
		$depuis = (string) self::v( $cfg, 'depuisLe', '' );
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $depuis ) ) {
			$jours = (int) floor( ( strtotime( Suivi_Horloge::today() . ' 00:00:00 UTC' ) - strtotime( $depuis . ' 00:00:00 UTC' ) ) / 86400 );
			if ( $jours > (int) $cfg['joursAvant'] ) {
				$cfg['joursAvant'] = $jours;
			}
		}
		return $cfg;
	}

	public function ajouter_joueur( $args ) {
		$code   = isset( $args['codeFFE'] ) ? trim( $args['codeFFE'] ) : '';
		$nom    = isset( $args['nom'] ) ? trim( $args['nom'] ) : '';
		$prenom = isset( $args['prenom'] ) ? trim( $args['prenom'] ) : '';
		$db     = $this->store->get( 'joueurs' );
		$fiche  = null;

		if ( $code || $nom ) {
			$res = $this->ffe->chercher_joueur( $code ? $code : $nom, $code ? '' : $prenom );
			if ( $code ) {
				foreach ( $res as $r ) {
					if ( $r['codeFFE'] === $code ) {
						$fiche = $r;
						break;
					}
				}
			}
			if ( ! $fiche && $res ) {
				$fiche = $res[0];
			}
		}
		if ( ! $fiche && ! $nom ) {
			throw new RuntimeException( 'Joueur introuvable' );
		}

		$joueur = Suivi_Joueurs::creer( $fiche, $args );
		foreach ( $db['joueurs'] as $j ) {
			if ( $j['id'] === $joueur['id'] ) {
				throw new RuntimeException( $joueur['nomComplet'] . ' est déjà suivi' );
			}
		}
		$db['joueurs'][] = $joueur;
		unset( $db['retires'][ $joueur['id'] ] ); // remis à la main : l'ajout du club pourra le reprendre
		$this->store->set( 'joueurs', $db );
		return $joueur;
	}

	/**
	 * Ajoute d'un coup tous les licenciés d'un club au-dessus d'un Elo.
	 * Le ClubRef se lit dans l'adresse de la page du club (Cannes Échecs = 311).
	 */
	public function ajouter_club( $club_ref, $elo_min = 0, $licence_a = false ) {
		if ( ! $club_ref ) {
			throw new RuntimeException( 'ClubRef manquant' );
		}
		$db        = $this->store->get( 'joueurs' );
		$licencies = $this->ffe->joueurs_du_club( $club_ref );
		if ( ! $licencies ) {
			throw new RuntimeException( "Aucun licencié trouvé pour le club $club_ref" );
		}
		$connus = array();
		foreach ( $db['joueurs'] as $j ) {
			$connus[ $j['id'] ] = true;
		}
		$retenus = array_values(
			array_filter(
				$licencies,
				function ( $f ) use ( $elo_min, $licence_a, $db ) {
					if ( $licence_a && 'A' !== strtoupper( trim( (string) self::v( $f, 'affiliation', '' ) ) ) ) {
						return false;
					}
					if ( ! empty( $f['codeFFE'] ) && isset( $db['retires'][ $f['codeFFE'] ] ) ) {
						return false; // retiré à la main : on ne le remet pas
					}
					return ( null === $f['elo'] ? 0 : $f['elo'] ) >= $elo_min;
				}
			)
		);
		$ajoutes = array();
		foreach ( $retenus as $fiche ) {
			$joueur = Suivi_Joueurs::creer( $fiche );
			if ( isset( $connus[ $joueur['id'] ] ) ) {
				continue;
			}
			$connus[ $joueur['id'] ] = true;
			$db['joueurs'][]          = $joueur;
			$ajoutes[]                = $joueur;
		}
		// Le classement du club sert de référence d'affichage.
		usort(
			$db['joueurs'],
			function ( $a, $b ) {
				return ( null === $b['elo'] ? 0 : $b['elo'] ) <=> ( null === $a['elo'] ? 0 : $a['elo'] );
			}
		);
		$this->store->set( 'joueurs', $db );
		return array(
			'club'    => $licencies[0]['club'],
			'total'   => count( $licencies ),
			'retenus' => count( $retenus ),
			'ajoutes' => $ajoutes,
		);
	}

	/**
	 * Masque l'engagement d'un joueur dans un tournoi (fiche de test d'un
	 * organisateur, homonyme…) : retiré tout de suite de l'état, du fil et de
	 * l'archive, et écarté des passages suivants.
	 */
	public function masquer( $ref, $joueur_id ) {
		$cle   = $ref . '|' . $joueur_id;
		$st    = $this->store->get( 'etat' );
		$infos = array( 'tournoi' => (string) $ref, 'joueur' => (string) $joueur_id );
		foreach ( $st['suivi'] as $s ) {
			if ( $s['tournoi']['ref'] . '|' . $s['joueurId'] === $cle ) {
				$infos = array( 'tournoi' => $s['tournoi']['nom'], 'joueur' => $s['nomPapi'], 'source' => $s['source'] );
			}
		}
		$m                  = $this->store->get( 'masques' );
		$m['liste'][ $cle ] = $infos + array( 'le' => Suivi_Horloge::iso() );
		$this->store->set( 'masques', $m );

		$garder      = function ( $x ) use ( $ref, $joueur_id ) {
			return ! ( (string) $x['tournoiRef'] === (string) $ref && $x['joueurId'] === $joueur_id );
		};
		$st['suivi'] = array_values(
			array_filter(
				$st['suivi'],
				function ( $s ) use ( $cle ) {
					return $s['tournoi']['ref'] . '|' . $s['joueurId'] !== $cle;
				}
			)
		);
		$this->store->set( 'etat', $st );
		$jl               = $this->store->get( 'journal' );
		$jl['evenements'] = array_values( array_filter( $jl['evenements'], $garder ) );
		$this->store->set( 'journal', $jl );
		$a            = $this->store->get( 'archive' );
		$a['parties'] = array_values( array_filter( $a['parties'], $garder ) );
		unset( $a['cles'][ $cle ] );
		$this->store->set( 'archive', $a );
	}

	/** Réaffiche un engagement masqué (il revient au passage suivant). */
	public function demasquer( $cle ) {
		$m = $this->store->get( 'masques' );
		unset( $m['liste'][ $cle ] );
		$this->store->set( 'masques', $m );
	}

	/** Retire un joueur et lui fait oublier fil, archive et caches. */
	public function retirer_joueur( $id ) {
		$db    = $this->store->get( 'joueurs' );
		$avant = count( $db['joueurs'] );
		foreach ( $db['joueurs'] as $j ) {
			if ( $j['id'] === $id ) {
				// Retenu pour que « Ajouter les joueurs du club » ne le remette pas.
				$db['retires'][ $id ] = array( 'nom' => $j['nomComplet'], 'le' => Suivi_Horloge::iso() );
			}
		}
		$db['joueurs'] = array_values(
			array_filter(
				$db['joueurs'],
				function ( $j ) use ( $id ) {
					return $j['id'] !== $id;
				}
			)
		);
		if ( count( $db['joueurs'] ) === $avant ) {
			throw new RuntimeException( 'Joueur inconnu' );
		}
		$st          = $this->store->get( 'etat' );
		$st['suivi'] = array_values(
			array_filter(
				$st['suivi'],
				function ( $s ) use ( $id ) {
					return $s['joueurId'] !== $id;
				}
			)
		);
		$jl = $this->store->get( 'journal' );
		Suivi_Journal::oublier( $jl, $id );
		$a = $this->store->get( 'archive' );
		Suivi_Archive::oublier( $a, $id );
		$cr = $this->store->get( 'chessresults' );
		unset( $cr['parJoueur'][ $id ] );
		$m = $this->store->get( 'masques' );
		foreach ( array_keys( $m['liste'] ) as $cle ) {
			if ( substr( $cle, -strlen( "|$id" ) ) === "|$id" ) {
				unset( $m['liste'][ $cle ] );
			}
		}
		$this->store->set( 'masques', $m );

		$this->store->set( 'joueurs', $db );
		$this->store->set( 'etat', $st );
		$this->store->set( 'journal', $jl );
		$this->store->set( 'archive', $a );
		$this->store->set( 'chessresults', $cr );
	}
}
