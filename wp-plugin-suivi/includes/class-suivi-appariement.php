<?php
/**
 * Rapprochement de noms entre l'annuaire et les fichiers de tournoi — portage
 * de src/appariement.js.
 *
 * Les fichiers Papi n'exposent ni licence ni identifiant : la seule clé est le
 * nom, dont l'orthographe et l'ordre des mots varient d'une source à l'autre.
 *
 * @package Suivi_Tournoi
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'SUIVI_CLI' ) ) {
	exit;
}

class Suivi_Appariement {

	/** Mots triés : rapproche "NOM Prénom" et "Prénom NOM". */
	private static function mots_tries( $s ) {
		$mots = explode( ' ', Suivi_FFE::norm_name( $s ) );
		sort( $mots, SORT_STRING );
		return implode( ' ', $mots );
	}

	/** Mots qui ne distinguent pas un club d'un autre. */
	const MOTS_CLUB_GENERIQUES = array( 'echecs', 'echiquier', 'chess', 'club', 'cercle', 'association', 'assoc', 'asso', 'academie', 'ecole', 'union', 'sportive', 'des', 'les', 'del', 'della' );

	/**
	 * Deux libellés de club désignent-ils le même club ? Les fichiers Papi les
	 * écrivent librement (« CANNES ECHECS ASSOC. » pour « Cannes Echecs ») :
	 * l'un contient l'autre, ou ils partagent un mot distinctif (ville, nom).
	 */
	public static function clubs_proches( $a, $b ) {
		$a = Suivi_FFE::norm_name( $a );
		$b = Suivi_FFE::norm_name( $b );
		if ( '' === $a || '' === $b || false !== strpos( $a, $b ) || false !== strpos( $b, $a ) ) {
			return true;
		}
		$mots = function ( $s ) {
			$out = array();
			foreach ( preg_split( '/[^a-z0-9]+/', strtolower( $s ) ) as $m ) {
				if ( strlen( $m ) >= 3 && ! in_array( $m, self::MOTS_CLUB_GENERIQUES, true ) ) {
					$out[ $m ] = true;
				}
			}
			return $out;
		};
		return (bool) array_intersect_key( $mots( $a ), $mots( $b ) );
	}

	/** Ordre des catégories FFE, du plus jeune au plus âgé. */
	const ORDRE_CATEGORIES = array( 'ppo', 'pou', 'pup', 'ben', 'min', 'cad', 'jun', 'sen', 'sep', 'vet' );

	/**
	 * Deux catégories sont-elles compatibles ? Même sexe et tranche égale ou
	 * voisine : la catégorie mémorisée peut dater d'avant le 1er septembre.
	 */
	public static function categories_proches( $a, $b ) {
		$a = strtolower( trim( (string) $a ) );
		$b = strtolower( trim( (string) $b ) );
		if ( ! preg_match( '/^([a-z]{3})([mf])$/', $a, $ma ) || ! preg_match( '/^([a-z]{3})([mf])$/', $b, $mb ) ) {
			return $a === $b || '' === $a || '' === $b;
		}
		if ( $ma[2] !== $mb[2] ) {
			return false;
		}
		$ia = array_search( $ma[1], self::ORDRE_CATEGORIES, true );
		$ib = array_search( $mb[1], self::ORDRE_CATEGORIES, true );
		return false === $ia || false === $ib || abs( $ia - $ib ) <= 1;
	}

	/**
	 * Vrai si la ligne porte le même nom mais visiblement pas la même personne :
	 * club ET catégorie connus des deux côtés, et tous deux sans rapport (club
	 * différent même écrit librement, catégorie ni égale ni voisine).
	 */
	public static function autre_personne( $joueur, $l ) {
		$club_j = isset( $joueur['club'] ) ? trim( (string) $joueur['club'] ) : '';
		$club_l = isset( $l['club'] ) ? trim( (string) $l['club'] ) : '';
		$cat_j  = isset( $joueur['cat'] ) ? trim( (string) $joueur['cat'] ) : '';
		$cat_l  = isset( $l['cat'] ) ? trim( (string) $l['cat'] ) : '';
		if ( '' === $club_j || '' === $club_l || '' === $cat_j || '' === $cat_l ) {
			return false;
		}
		return ! self::clubs_proches( $club_j, $club_l ) && ! self::categories_proches( $cat_j, $cat_l );
	}

	/** Le nom figure dans les lignes, mais seulement chez des homonymes. */
	public static function seulement_homonymes( $joueur, $lignes ) {
		$cible = self::mots_tries( $joueur['nomComplet'] );
		$vus   = 0;
		foreach ( is_array( $lignes ) ? $lignes : array() as $l ) {
			if ( self::mots_tries( isset( $l['nom'] ) ? $l['nom'] : '' ) === $cible ) {
				if ( ! self::autre_personne( $joueur, $l ) ) {
					return false;
				}
				$vus++;
			}
		}
		return $vus > 0;
	}

	/**
	 * Retrouve un joueur suivi parmi les lignes d'un tableau de tournoi.
	 * Comparaison directe, puis sans tenir compte de l'ordre des mots ; les
	 * homonymes sont départagés par le club, puis par l'Elo le plus proche.
	 */
	public static function trouver_joueur( $joueur, $lignes ) {
		$lignes = is_array( $lignes ) ? $lignes : array();
		$cible  = Suivi_FFE::norm_name( $joueur['nomComplet'] );
		$cands  = array_values(
			array_filter(
				$lignes,
				function ( $l ) use ( $cible ) {
					return Suivi_FFE::norm_name( isset( $l['nom'] ) ? $l['nom'] : '' ) === $cible;
				}
			)
		);

		if ( ! $cands ) {
			$triee = self::mots_tries( $joueur['nomComplet'] );
			$cands = array_values(
				array_filter(
					$lignes,
					function ( $l ) use ( $triee ) {
						return self::mots_tries( isset( $l['nom'] ) ? $l['nom'] : '' ) === $triee;
					}
				)
			);
		}

		// Homonyme évident : ni le même club, ni la même catégorie (âge + sexe).
		// Un seul des deux qui diffère reste accepté (changement de club en
		// cours de saison, catégorie mémorisée avant le 1er septembre).
		$cands = array_values(
			array_filter(
				$cands,
				function ( $l ) use ( $joueur ) {
					return ! self::autre_personne( $joueur, $l );
				}
			)
		);

		if ( count( $cands ) > 1 && ! empty( $joueur['club'] ) ) {
			$club     = Suivi_FFE::norm_name( $joueur['club'] );
			$par_club = array_values(
				array_filter(
					$cands,
					function ( $l ) use ( $club ) {
						return Suivi_FFE::norm_name( isset( $l['club'] ) ? $l['club'] : '' ) === $club;
					}
				)
			);
			if ( $par_club ) {
				$cands = $par_club;
			}
		}
		if ( count( $cands ) > 1 && ! empty( $joueur['elo'] ) ) {
			$best = $cands[0];
			for ( $i = 1; $i < count( $cands ); $i++ ) {
				$b = $cands[ $i ];
				if ( abs( ( isset( $best['elo'] ) ? (float) $best['elo'] : 0 ) - $joueur['elo'] )
					> abs( ( isset( $b['elo'] ) ? (float) $b['elo'] : 0 ) - $joueur['elo'] ) ) {
					$best = $b;
				}
			}
			$cands = array( $best );
		}
		return $cands ? $cands[0] : null;
	}

	/** Mots significatifs d'un nom de tournoi (4 lettres et plus, hors nombres). */
	private static function mots_cles( $nom ) {
		$out = array();
		foreach ( explode( ' ', Suivi_FFE::norm_name( $nom ) ) as $m ) {
			if ( strlen( $m ) >= 4 && ! preg_match( '/^\d+$/', $m ) ) {
				$out[ $m ] = true;
			}
		}
		return $out;
	}

	/**
	 * Un même tournoi français est publié par la FFE et par chess-results : on
	 * garde la version FFE. Mêmes dates de fin à deux jours près et au moins deux
	 * mots significatifs en commun valent doublon.
	 */
	public static function est_doublon( $tournoi_cr, $engagements_ffe ) {
		$mots_cr = self::mots_cles( isset( $tournoi_cr['nom'] ) ? $tournoi_cr['nom'] : '' );
		foreach ( $engagements_ffe as $e ) {
			$fin = ! empty( $e['tournoi']['dateFin'] ) ? $e['tournoi']['dateFin'] : ( isset( $e['tournoi']['dateDebut'] ) ? $e['tournoi']['dateDebut'] : null );
			if ( ! $fin || empty( $tournoi_cr['dateFin'] ) ) {
				continue;
			}
			if ( abs( Suivi_Horloge::parse( $fin ) - Suivi_Horloge::parse( $tournoi_cr['dateFin'] ) ) > 2 * 86400 ) {
				continue;
			}
			$communs = 0;
			foreach ( array_keys( self::mots_cles( isset( $e['tournoi']['nom'] ) ? $e['tournoi']['nom'] : '' ) ) as $m ) {
				if ( isset( $mots_cr[ $m ] ) ) {
					$communs++;
				}
			}
			if ( $communs >= 2 ) {
				return true;
			}
		}
		return false;
	}
}
