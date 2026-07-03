<?php
// pwntb-theme/single-berita.php
get_header();
?>
<main id="site-content" role="main">
  <div class="wrap">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
        <header class="entry-header">
          <h1 class="entry-title"><?php the_title(); ?></h1>
          <div class="entry-meta"><?php the_time('j F Y'); ?> — <?php the_author_posts_link(); ?></div>
        </header>
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="entry-thumbnail"><?php the_post_thumbnail('pwntb-hero'); ?></div>
        <?php endif; ?>
        <div class="entry-content"><?php the_content(); ?></div>
      </article>
    <?php endwhile; endif; ?>
  </div>
</main>
<?php get_footer();
