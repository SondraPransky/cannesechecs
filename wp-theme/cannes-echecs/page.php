<?php
/**
 * page.php — gabarit des pages de texte simples (Mentions légales, Confidentialité…).
 * Écrit à la main (pas généré par build-wp-theme.js) : le contenu vient de l'éditeur WordPress,
 * modifiable par les bénévoles dans Pages › Modifier.
 */
get_header(); ?>

<div class="page active">
<?php while (have_posts()) : the_post(); ?>
  <section class="hero-shared">
    <div class="container">
      <div class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span>›</span><span><?php the_title(); ?></span></div>
      <h1><?php the_title(); ?></h1>
    </div>
  </section>
  <section style="padding:56px 0 80px;background:var(--ivoire)">
    <div class="container">
      <article class="ce-texte">
        <?php the_content(); ?>
        <p class="ce-texte-maj">Dernière mise à jour : <?php echo esc_html(get_the_modified_date('j F Y')); ?></p>
      </article>
    </div>
  </section>
<?php endwhile; ?>
</div>

<style>
.ce-texte{max-width:720px;margin:0 auto;background:#fff;border-radius:16px;padding:40px 44px;box-shadow:0 1px 2px rgba(10,31,56,.06),0 8px 24px rgba(10,31,56,.06);color:var(--text);font-size:16px;line-height:1.65}
.ce-texte h2{font-family:'Cormorant Garamond',Georgia,serif;font-size:26px;line-height:1.15;color:var(--bleu);margin:32px 0 10px;text-wrap:balance}
.ce-texte h2:first-child{margin-top:0}
.ce-texte p{margin:0 0 12px;text-wrap:pretty}
.ce-texte ul{margin:0 0 12px;padding-left:22px}
.ce-texte li{margin-bottom:6px}
.ce-texte a{color:var(--bleu);text-decoration:underline;text-underline-offset:2px;overflow-wrap:anywhere}
.ce-texte-maj{margin-top:28px !important;font-size:13px;color:var(--muted)}
@media (max-width:640px){.ce-texte{padding:28px 20px;border-radius:12px}}
</style>

<?php get_footer(); ?>
