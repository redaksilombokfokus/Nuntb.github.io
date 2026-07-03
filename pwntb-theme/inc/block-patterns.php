<?php
// pwntb-theme/inc/block-patterns.php

if ( ! function_exists( 'pwntb_register_block_pattern_category' ) ) {
    function pwntb_register_block_pattern_category() {
        if ( function_exists( 'register_block_pattern_category' ) ) {
            register_block_pattern_category(
                'pwntb',
                array( 'label' => __( 'PWNU NTB', 'pwntb' ) )
            );
        }
    }
    add_action( 'init', 'pwntb_register_block_pattern_category' );
}

if ( ! function_exists( 'pwntb_register_block_patterns' ) ) {
    function pwntb_register_block_patterns() {
        if ( function_exists( 'register_block_pattern' ) ) {
            // Hero pattern
            register_block_pattern(
                'pwntb/hero',
                array(
                    'title'       => __( 'Hero PWNU NTB', 'pwntb' ),
                    'description' => __( 'Hero section with background, title, subtitle and CTAs.', 'pwntb' ),
                    'categories'  => array( 'pwntb' ),
                    'content'     => "<!-- wp:cover {\"url\":\"%url%\",\"dimRatio\":60,\"isDark\":true} -->\n<div class=\"wp-block-cover has-background-dim has-background-dim-60 has-dark-background\" style=\"background-image:url('%url%')\">\n<div class=\"wp-block-cover__inner-container\">\n<!-- wp:group {\"align\":\"full\"} -->\n<div class=\"wp-block-group alignfull\">\n<!-- wp:heading {\"level\":1,\"textAlign\":\"center\"} -->\n<h1 class=\"has-text-align-center\">Nahdlatul Ulama Nusa Tenggara Barat</h1>\n<!-- /wp:heading -->\n<!-- wp:paragraph {\"align\":\"center\"} -->\n<p class=\"has-text-align-center\">Merawat Jagat, Membangun Peradaban, Menguatkan Khidmah untuk Umat.</p>\n<!-- /wp:paragraph -->\n<!-- wp:buttons {\"layout\":{\"type\":\"flex\",\"justify\":\"center\"}} -->\n<div class=\"wp-block-buttons\">\n<!-- wp:button {\"className\":\"is-style-fill\"} -->\n<div class=\"wp-block-button is-style-fill\"><a class=\"wp-block-button__link\" href=\"/profil\">Profil PWNU</a></div>\n<!-- /wp:button -->\n<!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link\" href=\"/berita\">Berita Terbaru</a></div>\n<!-- /wp:button -->\n</div>\n<!-- /wp:buttons -->\n</div>\n<!-- /wp:group -->\n</div></div>\n<!-- /wp:cover -->"
                )
            );

            // Featured News pattern (Query Loop for Berita)
            register_block_pattern(
                'pwntb/featured-news',
                array(
                    'title'       => __( 'Featured News Grid', 'pwntb' ),
                    'description' => __( 'Grid of latest Berita posts with thumbnail, title and excerpt.', 'pwntb' ),
                    'categories'  => array( 'pwntb' ),
                    'content'     => "<!-- wp:query {\"query\":{\"perPage\":3,\"postType\":\"berita\",\"order\":\"desc\",\"orderby\":\"date\"},\"displayLayout\":{\"type\":\"grid\",\"columns\":3}} -->\n<div class=\"wp-block-query\">\n<!-- wp:post-template -->\n<!-- wp:group -->\n<div class=\"wp-block-group\">\n<!-- wp:post-featured-image {\"isLink\":true,\"sizeSlug\":\"pwntb-thumb\"} /-->\n<!-- wp:post-title {\"isLink\":true\"} /-->\n<!-- wp:post-excerpt /-->\n</div>\n<!-- /wp:group -->\n<!-- /wp:post-template -->\n</div>\n<!-- /wp:query -->"
                )
            );

            // Statistics pattern
            register_block_pattern(
                'pwntb/statistics',
                array(
                    'title'       => __( 'Statistics Counter', 'pwntb' ),
                    'description' => __( 'Four-column statistic counters for organization numbers.', 'pwntb' ),
                    'categories'  => array( 'pwntb' ),
                    'content'     => "<!-- wp:columns -->\n<div class=\"wp-block-columns\">\n<!-- wp:column -->\n<div class=\"wp-block-column\">\n<!-- wp:group -->\n<div class=\"wp-block-group\">\n<!-- wp:heading {\"level\":3\"} -->\n<h3>12</h3>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>PCNU Kabupaten/Kota</p>\n<!-- /wp:paragraph -->\n</div>\n<!-- /wp:group -->\n</div>\n<!-- /wp:column -->\n<!-- wp:column -->\n<div class=\"wp-block-column\">\n<div class=\"wp-block-group\">\n<h3>50</h3>\n<p>MWCNU Kecamatan</p>\n</div>\n</div>\n<!-- /wp:column -->\n<!-- wp:column -->\n<div class=\"wp-block-column\">\n<div class=\"wp-block-group\">\n<h3>200</h3>\n<p>Ranting NU</p>\n</div>\n</div>\n<!-- /wp:column -->\n<!-- wp:column -->\n<div class=\"wp-block-column\">\n<div class=\"wp-block-group\">\n<h3>30</h3>\n<p>Pondok Pesantren</p>\n</div>\n</div>\n<!-- /wp:column -->\n</div>\n<!-- /wp:columns -->"
                )
            );
        }
    }
    add_action( 'init', 'pwntb_register_block_patterns' );
}
