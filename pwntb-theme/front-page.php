<?php
// pwntb-theme/front-page.php
get_header();
?>

<main id="site-content" role="main">
    <?php get_template_part('pwntb-theme/template-parts/hero'); ?>

    <section class="pwntb-section pwntb-latest-berita">
        <div class="wrap">
            <h2><?php _e('Berita Terbaru', 'pwntb'); ?></h2>
            <?php
            $q = new WP_Query(array('post_type' => 'berita', 'posts_per_page' => 6));
            if ($q->have_posts()) :
                echo '<div class="pwntb-berita-grid">';
                while ($q->have_posts()) : $q->the_post();
                    get_template_part('pwntb-theme/template-parts/loop-berita');
                endwhile;
                echo '</div>';
                wp_reset_postdata();
            else :
                echo '<p>' . __('Belum ada berita.', 'pwntb') . '</p>';
            endif;
            ?>
        </div>
    </section>

    <?php get_template_part('pwntb-theme/template-parts/stats-counter'); ?>

</main>

<?php
get_footer();
