<?php
// pwntb-theme/template-parts/loop-berita.php
?>
<article class="pwntb-berita">
    <a href="<?php the_permalink(); ?>" class="berita-link">
        <?php if ( has_post_thumbnail() ) { the_post_thumbnail('medium'); } ?>
        <h3 class="berita-title"><?php the_title(); ?></h3>
    </a>
    <div class="berita-excerpt"><?php the_excerpt(); ?></div>
</article>
