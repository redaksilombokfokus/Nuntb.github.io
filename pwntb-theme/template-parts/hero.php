<?php
// pwntb-theme/template-parts/hero.php
?>
<section class="pwntb-hero">
    <div class="hero-inner">
        <h1 class="hero-title"><?php _e('Nahdlatul Ulama Nusa Tenggara Barat', 'pwntb'); ?></h1>
        <p class="hero-sub"><?php _e('Merawat Jagat, Membangun Peradaban, Menguatkan Khidmah untuk Umat.', 'pwntb'); ?></p>
        <div class="hero-cta">
            <a class="button" href="<?php echo esc_url( home_url('/profil') ); ?>"><?php _e('Profil PWNU', 'pwntb'); ?></a>
            <a class="button" href="<?php echo esc_url( home_url('/berita') ); ?>"><?php _e('Berita Terbaru', 'pwntb'); ?></a>
        </div>
    </div>
</section>
