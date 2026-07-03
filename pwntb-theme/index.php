<?php
// pwntb-theme/index.php - fallback
get_header();
?>
<main id="site-content" role="main">
    <div class="wrap">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> >
                <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry-summary"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; else : ?>
            <p><?php _e('Tidak ada konten ditemukan.', 'pwntb'); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer();
