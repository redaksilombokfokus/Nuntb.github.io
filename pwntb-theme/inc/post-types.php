<?php
// pwntb-theme/inc/post-types.php

function pwntb_register_post_types() {
    // Berita
    $labels = array(
        'name' => __('Berita', 'pwntb'),
        'singular_name' => __('Berita', 'pwntb'),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','excerpt','author','comments'),
        'rewrite' => array('slug' => 'berita'),
        'show_in_rest' => true,
    );
    register_post_type('berita', $args);

    // Artikel
    $labels2 = array(
        'name' => __('Artikel', 'pwntb'),
        'singular_name' => __('Artikel', 'pwntb'),
    );
    $args2 = array(
        'labels' => $labels2,
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','excerpt','author'),
        'rewrite' => array('slug' => 'artikel'),
        'show_in_rest' => true,
    );
    register_post_type('artikel', $args2);

    // Agenda (events)
    $labels3 = array(
        'name' => __('Agenda', 'pwntb'),
        'singular_name' => __('Agenda', 'pwntb'),
    );
    $args3 = array(
        'labels' => $labels3,
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','excerpt','custom-fields'),
        'rewrite' => array('slug' => 'agenda'),
        'show_in_rest' => true,
    );
    register_post_type('agenda', $args3);

    // Galeri
    $labels4 = array(
        'name' => __('Galeri', 'pwntb'),
        'singular_name' => __('Galeri', 'pwntb'),
    );
    $args4 = array(
        'labels' => $labels4,
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','gallery'),
        'rewrite' => array('slug' => 'galeri'),
        'show_in_rest' => true,
    );
    register_post_type('galeri', $args4);

    // Direktori: Pesantren
    $labels5 = array(
        'name' => __('Pesantren', 'pwntb'),
        'singular_name' => __('Pesantren', 'pwntb'),
    );
    $args5 = array(
        'labels' => $labels5,
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','custom-fields'),
        'rewrite' => array('slug' => 'pesantren'),
        'show_in_rest' => true,
    );
    register_post_type('pesantren', $args5);

    // Pengurus (people/profile)
    $labels6 = array(
        'name' => __('Pengurus', 'pwntb'),
        'singular_name' => __('Pengurus', 'pwntb'),
    );
    $args6 = array(
        'labels' => $labels6,
        'public' => true,
        'has_archive' => false,
        'supports' => array('title','editor','thumbnail','custom-fields','excerpt'),
        'rewrite' => array('slug' => 'pengurus'),
        'show_in_rest' => true,
    );
    register_post_type('pengurus', $args6);

    // Taxonomies
    register_taxonomy('kategori_berita', array('berita','artikel'), array(
        'label' => __('Kategori Berita','pwntb'),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));

    register_taxonomy('wilayah', array('pesantren','pengurus','pcnu'), array(
        'label' => __('Wilayah (Kabupaten/Kota)','pwntb'),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));

    register_taxonomy('lembaga', array('pengurus','galeri','berita'), array(
        'label' => __('Lembaga / Banom','pwntb'),
        'hierarchical' => false,
        'show_in_rest' => true,
    ));
}
add_action('init', 'pwntb_register_post_types');
