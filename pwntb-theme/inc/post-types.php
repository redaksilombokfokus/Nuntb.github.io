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

    // Agenda
    $labels2 = array(
        'name' => __('Agenda', 'pwntb'),
        'singular_name' => __('Agenda', 'pwntb'),
    );
    $args2 = array(
        'labels' => $labels2,
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','excerpt'),
        'rewrite' => array('slug' => 'agenda'),
        'show_in_rest' => true,
    );
    register_post_type('agenda', $args2);
}
add_action('init', 'pwntb_register_post_types');
