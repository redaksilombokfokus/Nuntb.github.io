<?php
/*
Template Name: Profil PWNU
*/
get_header();
?>
<main id="site-content" role="main">
  <div class="wrap">
    <h1><?php the_title(); ?></h1>
    <section class="profil-content">
      <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
    </section>
    <section class="struktur">
      <h2><?php _e('Struktur Organisasi', 'pwntb'); ?></h2>
      <p><?php _e('Masukkan struktur organisasi PWNU NTB di sini (gambar atau daftar).', 'pwntb'); ?></p>
    </section>
  </div>
</main>
<?php get_footer();
