<?php
// pwntb-theme/inc/enqueue.php

function pwntb_enqueue_assets() {
    wp_enqueue_style('pwntb-main', get_template_directory_uri() . '/pwntb-theme/assets/css/main.css', array(), '0.1.1');
    wp_enqueue_script('pwntb-main', get_template_directory_uri() . '/pwntb-theme/assets/js/main.js', array('jquery'), '0.1.1', true);
    wp_localize_script('pwntb-main', 'pwntbAjax', array('ajax_url' => admin_url('admin-ajax.php')));

    // Load Google Maps on pages that need it (example: directory template)
    if (is_page_template('template-directory.php') || is_singular('pesantren')) {
        wp_enqueue_script('google-maps', 'https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY', array(), null, true);
    }
}
add_action('wp_enqueue_scripts', 'pwntb_enqueue_assets');
