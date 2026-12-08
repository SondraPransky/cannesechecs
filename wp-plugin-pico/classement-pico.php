<?php
/**
 * Plugin Name: Classement Pico Elo — Cannes Échecs
 * Description: L'outil Pico Elo dans l'admin : calculer le classement (données enregistrées dans le site) et le publier sur la page Tournois en un clic.
 * Version: 1.1.0
 * Author: Cannes Échecs
 * Requires PHP: 7.4
 * Text Domain: classement-pico
 *
 * Fonctionnement :
 *  - Admin › Classement Pico › Calculer le classement : l'outil Pico Elo (outil/pico-elo.html, copie de
 *    PicoElo_Cannes.html) s'ouvre dans l'admin. Ses données sont enregistrées dans le site (option
 *    ce_pico_donnees, révision anti-écrasement, 14 sauvegardes quotidiennes) ; son bouton « Publier sur le
 *    site » met le classement en ligne directement.
 *  - Admin › Classement Pico › Publier un fichier : choisir un classement.html → Publier (secours).
 *  - Le fichier est vérifié (classement Pico Elo, sans script), rangé dans uploads/pico-elo/classement.html,
 *    et l'ancien est archivé (12 dernières versions) : « Revenir à la version précédente » possible.
 *  - Le thème affiche ce fichier via ce_pico_classement_url() (sinon, sa copie de secours).
 */

if (!defined('ABSPATH')) exit;

final class CE_Classement_Pico {
	const PAGE    = 'classement-pico';
	const PAGE_OUTIL = 'classement-pico-outil';
	const OPT_DONNEES = 'ce_pico_donnees';  // JSON de l'outil (joueurs, tournois, absences, saisons)
	const OPT_REV     = 'ce_pico_rev';      // révision (+1 à chaque enregistrement)
	const OPT_MAJ     = 'ce_pico_maj';      // [horodatage, nom] du dernier enregistrement
	const OPT_SAUV    = 'ce_pico_sauvegardes'; // [date => JSON] une par jour, 14 dernières
	const MAX_DONNEES = 5242880;            // 5 Mo
	const DROIT   = 'edit_posts';           // Éditeurs (Romuald, Marlies) et administrateurs
	const DOSSIER = 'pico-elo';
	const FICHIER = 'classement.html';
	const MAX_ARCHIVES = 12;
	const MAX_OCTETS   = 3145728;           // 3 Mo

	public static function init() {
		add_action('admin_menu', [__CLASS__, 'menu']);
		add_action('admin_post_ce_pico_publier', [__CLASS__, 'publier']);
		add_action('admin_post_ce_pico_restaurer', [__CLASS__, 'restaurer']);
		add_action('admin_post_ce_pico_outil', [__CLASS__, 'servir_outil']);
		add_action('admin_post_ce_pico_export', [__CLASS__, 'exporter_donnees']);
		add_action('wp_ajax_ce_pico_lire', [__CLASS__, 'ajax_lire']);
		add_action('wp_ajax_ce_pico_sauver', [__CLASS__, 'ajax_sauver']);
		add_action('wp_ajax_ce_pico_publier_html', [__CLASS__, 'ajax_publier']);
	}

	/* ── Emplacements ───────────────────────────────────────── */
	private static function dir()  { $u = wp_upload_dir(); return trailingslashit($u['basedir']) . self::DOSSIER; }
	private static function url()  { $u = wp_upload_dir(); return trailingslashit($u['baseurl']) . self::DOSSIER; }
	private static function chemin() { return self::dir() . '/' . self::FICHIER; }
	private static function archives() {
		$f = glob(self::dir() . '/archives/classement-*.html') ?: [];
		rsort($f); // plus récent d'abord (nom horodaté)
		return $f;
	}

	/** URL publique du classement en ligne (avec version anti-cache), ou '' s'il n'y en a pas encore. */
	public static function url_publique() {
		$p = self::chemin();
		return file_exists($p) ? self::url() . '/' . self::FICHIER . '?v=' . filemtime($p) : '';
	}

	/** Libellé lisible tiré du fichier, ex. « Après PICO Novembre · 28 novembre 2026 · 149 joueurs ». */
	private static function libelle($html) {
		$txt = html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8');
		$txt = preg_replace('/\s+/u', ' ', $txt);
		if (preg_match('/(apr[èe]s\s+pico[^·]*·[^·]*·\s*\d+\s*joueurs?)/iu', $txt, $m)) return trim($m[1]);
		return '';
	}

	/* ── Contrôle du fichier ────────────────────────────────── */
	private static function verifier($html) {
		if ($html === '' || strlen($html) > self::MAX_OCTETS) return 'Le fichier est vide ou trop gros.';
		if (stripos($html, 'Pico Elo') === false) return 'Ce fichier n\'est pas un classement Pico Elo. Dans l\'outil, utilisez le bouton « Publier sur le site » : il télécharge le bon fichier (classement.html).';
		// Le classement est une page statique (HTML + CSS) : tout script est refusé.
		if (preg_match('/<\s*script|javascript\s*:|<\s*(iframe|object|embed|form)\b|\son[a-z]+\s*=/i', $html)) {
			return 'Ce fichier contient des éléments non autorisés (script). Utilisez le fichier produit par le bouton « Publier sur le site » de l\'outil Pico Elo.';
		}
		return '';
	}

	/* ── Actions ────────────────────────────────────────────── */
	private static function retour($cle, $msg) {
		wp_safe_redirect(add_query_arg([$cle => rawurlencode($msg)], admin_url('admin.php?page=' . self::PAGE)));
		exit;
	}

	/** Vérifie et met en ligne un classement (archive l'ancien). Renvoie '' si OK, sinon le message d'erreur. */
	private static function enregistrer_classement($html) {
		$err = self::verifier($html);
		if ($err) return $err;
		if (!wp_mkdir_p(self::dir() . '/archives')) return 'Impossible de créer le dossier du classement sur le serveur.';
		if (file_exists(self::chemin())) {
			copy(self::chemin(), self::dir() . '/archives/classement-' . gmdate('Ymd-His', filemtime(self::chemin())) . '.html');
			foreach (array_slice(self::archives(), self::MAX_ARCHIVES) as $vieux) @unlink($vieux);
		}
		if (file_put_contents(self::chemin(), $html) === false) return 'L\'enregistrement a échoué. Réessayez.';
		return '';
	}

	public static function publier() {
		if (!current_user_can(self::DROIT)) wp_die('Accès refusé.');
		check_admin_referer('ce_pico_publier');
		$f = $_FILES['classement'] ?? null;
		if (!$f || !empty($f['error']) || !is_uploaded_file($f['tmp_name'])) self::retour('pico_err', 'Aucun fichier reçu. Cliquez sur « Choisir un fichier » et sélectionnez classement.html.');
		if (!preg_match('/\.html?$/i', $f['name'])) self::retour('pico_err', 'Le fichier doit être une page .html (classement.html).');
		$html = (string) file_get_contents($f['tmp_name']);
		$err = self::enregistrer_classement($html);
		if ($err) self::retour('pico_err', $err);
		$lib = self::libelle($html);
		self::retour('pico_ok', 'Classement publié' . ($lib ? ' : ' . $lib : '') . '. Il est en ligne sur la page Tournois.');
	}

	/* ── Outil Pico Elo dans l'admin ────────────────────────── */
	/** Sert l'outil (dans l'iframe de l'écran « Calculer le classement ») avec sa configuration WordPress. */
	public static function servir_outil() {
		if (!current_user_can(self::DROIT)) wp_die('Accès refusé.');
		$f = plugin_dir_path(__FILE__) . 'outil/pico-elo.html';
		if (!is_readable($f)) wp_die('Outil Pico Elo introuvable dans le plugin (outil/pico-elo.html).');
		$html = (string) file_get_contents($f);
		$conf = wp_json_encode([
			'ajax'  => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('ce_pico_ajax'),
			'site'  => home_url('/tournois/#tournois-pico'),
		]);
		$html = preg_replace_callback('/<head(\s[^>]*)?>/i', function ($m) use ($conf) {
			return $m[0] . '<script>window.PICO_WP=' . $conf . ';</script>';
		}, $html, 1);
		nocache_headers();
		header('Content-Type: text/html; charset=utf-8');
		header('X-Frame-Options: SAMEORIGIN');
		echo $html; // fichier du plugin, non modifiable depuis le site
		exit;
	}

	private static function ajax_controle() {
		if (!current_user_can(self::DROIT)) wp_send_json_error(['message' => 'Accès refusé.'], 403);
		if (!check_ajax_referer('ce_pico_ajax', false, false)) wp_send_json_error(['message' => 'Session expirée : rechargez la page (F5).'], 403);
	}

	public static function ajax_lire() {
		self::ajax_controle();
		$rev = (int) get_option(self::OPT_REV, 0);
		if (!empty($_POST['rev_seule'])) wp_send_json_success(['rev' => $rev]);
		$raw = (string) get_option(self::OPT_DONNEES, '');
		$donnees = $raw !== '' ? json_decode($raw) : null; // objets conservés ({} reste {})
		wp_send_json_success(['rev' => $rev, 'donnees' => $donnees]);
	}

	public static function ajax_sauver() {
		self::ajax_controle();
		$raw = isset($_POST['donnees']) ? (string) wp_unslash($_POST['donnees']) : '';
		if ($raw === '' || strlen($raw) > self::MAX_DONNEES) wp_send_json_error(['message' => 'Données vides ou trop grosses.']);
		$d = json_decode($raw);
		if (!is_object($d) || !isset($d->joueurs) || !is_object($d->joueurs) || ($d->schema ?? '') !== 'pico-elo') wp_send_json_error(['message' => 'Données Pico Elo invalides.']);
		$rev = (int) get_option(self::OPT_REV, 0);
		if (empty($_POST['forcer']) && (int) ($_POST['rev'] ?? -1) !== $rev) {
			wp_send_json_error(['conflit' => true, 'message' => 'Les données ont été modifiées par une autre personne.']);
		}
		// Sauvegarde du jour (état avant la 1re modification de la journée), 14 jours gardés
		$avant = (string) get_option(self::OPT_DONNEES, '');
		if ($avant !== '') {
			$sauv = get_option(self::OPT_SAUV, []);
			if (!is_array($sauv)) $sauv = [];
			$jour = wp_date('Y-m-d');
			if (!isset($sauv[$jour])) {
				$sauv[$jour] = $avant;
				krsort($sauv);
				$sauv = array_slice($sauv, 0, 14, true);
				update_option(self::OPT_SAUV, $sauv, false);
			}
		}
		update_option(self::OPT_DONNEES, $raw, false);
		update_option(self::OPT_REV, $rev + 1, false);
		$u = wp_get_current_user();
		update_option(self::OPT_MAJ, [time(), $u ? $u->display_name : ''], false);
		wp_send_json_success(['rev' => $rev + 1]);
	}

	public static function ajax_publier() {
		self::ajax_controle();
		$html = isset($_POST['html']) ? (string) wp_unslash($_POST['html']) : '';
		$err = self::enregistrer_classement($html);
		if ($err) wp_send_json_error(['message' => $err]);
		$lib = self::libelle($html);
		wp_send_json_success([
			'message' => 'Classement publié' . ($lib ? ' : ' . $lib : '') . '. Il est en ligne sur la page Tournois.',
			'url'     => home_url('/tournois/#tournois-pico'),
		]);
	}

	/** Copie de secours des données de l'outil (.json, rechargeable dans l'outil). */
	public static function exporter_donnees() {
		if (!current_user_can(self::DROIT)) wp_die('Accès refusé.');
		check_admin_referer('ce_pico_export');
		$raw = (string) get_option(self::OPT_DONNEES, '');
		if ($raw === '') self::retour('pico_err', 'Aucune donnée enregistrée pour l\'instant.');
		nocache_headers();
		header('Content-Type: application/json; charset=utf-8');
		header('Content-Disposition: attachment; filename="pico_elo_' . wp_date('Y-m-d') . '.json"');
		echo $raw;
		exit;
	}

	public static function restaurer() {
		if (!current_user_can(self::DROIT)) wp_die('Accès refusé.');
		check_admin_referer('ce_pico_restaurer');
		$arch = self::archives();
		if (!$arch) self::retour('pico_err', 'Aucune version précédente à remettre.');
		$prec = $arch[0];
		$html = (string) file_get_contents($prec);
		if (self::verifier($html)) self::retour('pico_err', 'La version précédente est illisible.');
		file_put_contents(self::chemin(), $html);
		@unlink($prec); // elle redevient la version en ligne
		$lib = self::libelle($html);
		self::retour('pico_ok', 'Version précédente remise en ligne' . ($lib ? ' : ' . $lib : '') . '.');
	}

	/* ── Écran d'admin ──────────────────────────────────────── */
	public static function menu() {
		add_menu_page('Classement Pico Elo', 'Classement Pico', self::DROIT, self::PAGE_OUTIL, [__CLASS__, 'page_outil'], 'dashicons-awards', 27);
		add_submenu_page(self::PAGE_OUTIL, 'Calculer le classement Pico', 'Calculer le classement', self::DROIT, self::PAGE_OUTIL, [__CLASS__, 'page_outil']);
		add_submenu_page(self::PAGE_OUTIL, 'Publier un classement', 'Classement en ligne', self::DROIT, self::PAGE, [__CLASS__, 'page']);
	}

	public static function page_outil() {
		$src = admin_url('admin-post.php?action=ce_pico_outil');
		?>
		<div class="wrap" style="margin:10px 20px 0 0">
			<h1 style="margin-bottom:6px">Calculer le classement Pico</h1>
			<p style="margin:0 0 10px;color:#50575e">Importez les grilles du Pico (fichiers <code>.papi</code> ou <code>.html</code>), puis cliquez sur <strong>« Publier sur le site »</strong>. Tout est enregistré automatiquement dans le site.</p>
			<iframe src="<?php echo esc_url($src); ?>" title="Outil Pico Elo" style="width:100%;height:calc(100vh - 170px);min-height:600px;border:1px solid #dcdcde;border-radius:8px;background:#faf8f4"></iframe>
		</div>
		<?php
	}

	public static function page() {
		$ok  = isset($_GET['pico_ok'])  ? sanitize_text_field(wp_unslash(rawurldecode($_GET['pico_ok'])))  : '';
		$err = isset($_GET['pico_err']) ? sanitize_text_field(wp_unslash(rawurldecode($_GET['pico_err']))) : '';
		$url = self::url_publique();
		$enligne = file_exists(self::chemin());
		$lib = $enligne ? self::libelle((string) file_get_contents(self::chemin())) : '';
		$page_tournois = home_url('/tournois/#tournois-pico');
		?>
		<div class="wrap" style="max-width:900px">
			<h1>Classement Pico Elo</h1>
			<?php if ($ok)  echo '<div class="notice notice-success"><p><strong>' . esc_html($ok) . '</strong></p></div>'; ?>
			<?php if ($err) echo '<div class="notice notice-error"><p><strong>' . esc_html($err) . '</strong></p></div>'; ?>

			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px 20px;margin:16px 0">
				<h2 style="margin-top:0">Classement en ligne</h2>
				<?php if ($enligne): ?>
					<p style="font-size:15px"><?php echo $lib ? '<strong>' . esc_html($lib) . '</strong><br>' : ''; ?>
					Publié le <?php echo esc_html(wp_date('j F Y à H\hi', filemtime(self::chemin()))); ?>.
					<a href="<?php echo esc_url($page_tournois); ?>" target="_blank" rel="noopener">Voir sur le site</a></p>
				<?php else: ?>
					<p>Aucun classement publié depuis cet écran pour l'instant (le site affiche le classement de secours fourni avec le thème).</p>
				<?php endif; ?>
			</div>

			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px 20px;margin:16px 0">
				<h2 style="margin-top:0">Publier un nouveau classement</h2>
				<ol style="font-size:14px;line-height:1.8">
					<li><em>Le plus simple :</em> menu <strong>Classement Pico › Calculer le classement</strong>, puis « Publier sur le site » dans l'outil : c'est en ligne directement, sans fichier. Sinon, avec un fichier :</li>
					<li>Dans l'outil Pico Elo, après le calcul, cliquez sur <strong>« Publier sur le site »</strong> : le fichier <code>classement.html</code> se télécharge (dossier Téléchargements).</li>
					<li>Ici, cliquez sur <strong>« Choisir un fichier »</strong> et sélectionnez ce <code>classement.html</code>.</li>
					<li>Cliquez sur <strong>« Publier le classement »</strong>. C'est en ligne tout de suite.</li>
				</ol>
				<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
					<input type="hidden" name="action" value="ce_pico_publier">
					<?php wp_nonce_field('ce_pico_publier'); ?>
					<p><input type="file" name="classement" accept=".html,text/html" required></p>
					<p><button type="submit" class="button button-primary button-hero">Publier le classement</button></p>
				</form>
			</div>

			<?php if (self::archives()): ?>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px 20px;margin:16px 0">
				<h2 style="margin-top:0">Une erreur ?</h2>
				<p>Remettre en ligne le classement qui était publié avant le dernier.</p>
				<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('Remettre la version précédente du classement ?');">
					<input type="hidden" name="action" value="ce_pico_restaurer">
					<?php wp_nonce_field('ce_pico_restaurer'); ?>
					<button type="submit" class="button">Revenir à la version précédente</button>
				</form>
			</div>
			<?php endif; ?>

			<?php $maj = get_option(self::OPT_MAJ); if (get_option(self::OPT_DONNEES, '') !== ''): ?>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px 20px;margin:16px 0">
				<h2 style="margin-top:0">Données de l'outil</h2>
				<p><?php if (is_array($maj)) echo 'Dernier enregistrement le ' . esc_html(wp_date('j F Y à H\hi', (int) $maj[0])) . ($maj[1] ? ' par ' . esc_html($maj[1]) : '') . '. '; ?>
				Une sauvegarde est gardée automatiquement chaque jour (14 jours).</p>
				<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
					<input type="hidden" name="action" value="ce_pico_export">
					<?php wp_nonce_field('ce_pico_export'); ?>
					<button type="submit" class="button">Télécharger une copie des données (.json)</button>
				</form>
			</div>
			<?php endif; ?>

			<?php if ($url): ?>
			<h2>Aperçu</h2>
			<iframe src="<?php echo esc_url($url); ?>" title="Aperçu du classement" style="width:100%;height:520px;border:1px solid #dcdcde;border-radius:8px;background:#faf8f4"></iframe>
			<?php endif; ?>
		</div>
		<?php
	}
}
CE_Classement_Pico::init();

/** Pour le thème : URL du classement publié depuis l'admin, ou '' (le thème prend alors sa copie). */
function ce_pico_classement_url() {
	return CE_Classement_Pico::url_publique();
}
