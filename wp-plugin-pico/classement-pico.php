<?php
/**
 * Plugin Name: Classement Pico Elo — Cannes Échecs
 * Description: Publie le classement Pico Elo (fichier classement.html produit par l'outil Pico Elo) sur la page Tournois, en un clic depuis l'admin.
 * Version: 1.0.0
 * Author: Cannes Échecs
 * Requires PHP: 7.4
 * Text Domain: classement-pico
 *
 * Fonctionnement :
 *  - Admin › Classement Pico : choisir le classement.html téléchargé depuis l'outil → Publier.
 *  - Le fichier est vérifié (classement Pico Elo, sans script), rangé dans uploads/pico-elo/classement.html,
 *    et l'ancien est archivé (12 dernières versions) : « Revenir à la version précédente » possible.
 *  - Le thème affiche ce fichier via ce_pico_classement_url() (sinon, sa copie de secours).
 */

if (!defined('ABSPATH')) exit;

final class CE_Classement_Pico {
	const PAGE    = 'classement-pico';
	const DROIT   = 'edit_posts';           // Éditeurs (Romuald, Marlies) et administrateurs
	const DOSSIER = 'pico-elo';
	const FICHIER = 'classement.html';
	const MAX_ARCHIVES = 12;
	const MAX_OCTETS   = 3145728;           // 3 Mo

	public static function init() {
		add_action('admin_menu', [__CLASS__, 'menu']);
		add_action('admin_post_ce_pico_publier', [__CLASS__, 'publier']);
		add_action('admin_post_ce_pico_restaurer', [__CLASS__, 'restaurer']);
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

	public static function publier() {
		if (!current_user_can(self::DROIT)) wp_die('Accès refusé.');
		check_admin_referer('ce_pico_publier');
		$f = $_FILES['classement'] ?? null;
		if (!$f || !empty($f['error']) || !is_uploaded_file($f['tmp_name'])) self::retour('pico_err', 'Aucun fichier reçu. Cliquez sur « Choisir un fichier » et sélectionnez classement.html.');
		if (!preg_match('/\.html?$/i', $f['name'])) self::retour('pico_err', 'Le fichier doit être une page .html (classement.html).');
		$html = (string) file_get_contents($f['tmp_name']);
		$err = self::verifier($html);
		if ($err) self::retour('pico_err', $err);

		if (!wp_mkdir_p(self::dir() . '/archives')) self::retour('pico_err', 'Impossible de créer le dossier du classement sur le serveur.');
		// Archive l'actuel avant de le remplacer
		if (file_exists(self::chemin())) {
			copy(self::chemin(), self::dir() . '/archives/classement-' . gmdate('Ymd-His', filemtime(self::chemin())) . '.html');
			foreach (array_slice(self::archives(), self::MAX_ARCHIVES) as $vieux) @unlink($vieux);
		}
		if (file_put_contents(self::chemin(), $html) === false) self::retour('pico_err', 'L\'enregistrement a échoué. Réessayez.');
		$lib = self::libelle($html);
		self::retour('pico_ok', 'Classement publié' . ($lib ? ' : ' . $lib : '') . '. Il est en ligne sur la page Tournois.');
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
		add_menu_page('Classement Pico Elo', 'Classement Pico', self::DROIT, self::PAGE, [__CLASS__, 'page'], 'dashicons-awards', 27);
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
