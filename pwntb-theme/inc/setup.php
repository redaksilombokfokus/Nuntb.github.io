<?php
// pwntb-theme/inc/setup.php

function pwntb_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption'));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('pwntb-theme/assets/css/main.css');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'pwntb'),
        'footer'  => __('Footer Menu', 'pwntb'),
    ));
}
add_action('after_setup_theme', 'pwntb_setup');
