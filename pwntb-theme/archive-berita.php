<?php
// pwntb-theme/archive-berita.php
get_header();
?>
<main id="site-content" role="main">
  <div class="wrap">
    <header class="archive-header"><h1><?php post_type_archive_title(); ?></h1></header>
    <?php if ( have_posts() ) : ?>
      <div class="pwntb-berita-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <article <?php post_class('pwntb-article'); ?>>
            <a href="<?php the_permalink(); ?>">
              <?php if ( has_post_thumbnail() ) the_post_thumbnail('pwntb-thumb'); ?>
              <h2><?php the_title(); ?></h2>
            </a>
            <div class="excerpt"><?php the_excerpt(); ?></div>
          </article>
        <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <p><?php _e('Belum ada berita.', 'pwntb'); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer();
