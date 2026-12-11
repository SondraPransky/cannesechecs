<?php
/**
 * single-actualite.php — page d'un article
 * Chaque article a sa propre URL, ses metas OG (ce_meta_tags) et sa galerie.
 */
get_header();

while (have_posts()) : the_post();
    $pid     = get_the_ID();
    $badge   = get_field('badge') ?: 'Actualité';
    $cat     = get_field('categorie') ?: 'Vie du club';
    $emoji   = get_field('emoji') ?: '♟';
    $img_url = ce_actu_image_url($pid);
    $gallery = get_field('gallery') ?: [];
    $c       = ce_actu_cadrage($pid);
    $extrait = ce_actu_resume(get_post(), 25);
?>

<div id="page-article" class="page active">

  <section class="article-hero">
    <div class="container" style="max-width:800px">
      <div class="breadcrumb" style="color:rgba(255,255,255,.62);display:flex;align-items:center;gap:8px;font-size:12px;margin-bottom:20px">
        <a href="<?php echo esc_url(home_url('/')); ?>" style="color:rgba(255,255,255,.62)">Accueil</a><span>›</span>
        <a href="<?php echo esc_url(home_url('/actualites/')); ?>" style="color:rgba(255,255,255,.62)">Actualités</a><span>›</span>
        <span style="color:var(--gold)">Article</span>
      </div>
      <div class="badge badge-gold" style="margin-bottom:16px"><?php echo esc_html($badge); ?></div>
      <h1 style="font-size:46px;color:#fff;line-height:1.1;margin-bottom:16px"><?php the_title(); ?></h1>
      <div class="gold-bar" style="margin:0 0 18px"></div>
      <div class="article-meta">
        <div class="meta-item"><span><svg class="ic" viewBox="0 0 24 24"><use href="#ic-calendar"/></svg></span> <?php echo esc_html(get_the_date('j F Y')); ?></div>
        <div class="meta-item"><span class="cat-dot"></span> <?php echo esc_html($cat); ?></div>
      </div>
    </div>
  </section>

  <div class="article-content-wrap">
    <div class="container" style="max-width:800px">
      <?php if ($img_url) : ?>
        <div class="article-featured-img" style="background:url('<?php echo esc_url($img_url); ?>') <?php echo esc_attr($c['pos'] . '/' . $c['fit']); ?> no-repeat,<?php echo esc_attr($c['fond']); ?>" role="img" aria-label="<?php the_title_attribute(); ?>"></div>
      <?php else : ?>
        <div class="article-featured-img" style="background:<?php echo esc_attr($c['fond']); ?>"><?php echo esc_html($emoji); ?></div>
      <?php endif; ?>

      <div class="article-body"><?php the_content(); ?></div>

      <?php if ($gallery) : ?>
        <div class="art-gallery">
          <p class="art-gallery-label">Photos</p>
          <div class="art-gallery-grid">
            <?php foreach ($gallery as $i => $g) : ?>
              <div class="art-gallery-item" onclick="openLightbox(<?php echo (int) $i; ?>)">
                <img src="<?php echo esc_url($g['sizes']['large'] ?? $g['url']); ?>" alt="<?php echo esc_attr(get_the_title() . ', photo ' . ($i + 1)); ?>" loading="lazy" decoding="async">
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="article-share">
        <button id="share-toggle" class="share-btn share-toggle" aria-expanded="false" aria-controls="share-icons" onclick="toggleShare(this)"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>Partager</button>
        <div id="share-icons" class="share-icons" hidden>
          <button class="share-ico" onclick="shareFb()" aria-label="Partager sur Facebook" title="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="currentColor"><path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H7v4h2v9h4v-9h3l1-4h-4V9c0-.6.4-1 1-1z"/></svg></button>
          <button class="share-ico" onclick="shareLi()" aria-label="Partager sur LinkedIn" title="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.6c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V21H9z"/></svg></button>
          <button class="share-ico" onclick="shareTw()" aria-label="Partager sur X" title="X"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></button>
          <button id="share-native" class="share-ico" style="display:none" onclick="shareNative()" aria-label="Partager sur Instagram, WhatsApp…" title="Instagram, WhatsApp…"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></button>
          <button id="share-copy" class="share-ico" onclick="copyShareLink(this)" aria-label="Copier le lien" title="Copier le lien"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/></svg></button>
          <span id="share-status" class="share-status" role="status" aria-live="polite"></span>
        </div>
      </div>

    </div>
  </div>

  <section class="article-related">
    <div class="container">
      <h2 style="font-size:var(--fs-h2);color:var(--bleu);margin-bottom:30px">Autres actualités</h2>
      <div class="actu-grid">
        <?php
        $related = get_posts([
            'post_type'    => 'actualite',
            'numberposts'  => 3,
            'post_status'  => 'publish',
            'post__not_in' => [$pid],
        ]);
        foreach ($related as $r) {
            echo ce_actu_card($r, false);
        }
        ?>
      </div>
    </div>
  </section>
</div><!-- fin page-article -->

<script>
window._shareUrl   = <?php echo wp_json_encode(get_permalink()); ?>;
window._shareTitle = <?php echo wp_json_encode(get_the_title()); ?>;
window._shareText  = <?php echo wp_json_encode($extrait . ' | Cannes Échecs'); ?>;
window.CE_GALLERY  = <?php echo wp_json_encode(array_values(array_map(fn($g) => $g['url'], $gallery))); ?>;
</script>

<?php
endwhile;
get_footer(); ?>
