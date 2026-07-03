<?php
// pwntb-theme/inc/setup.php

function pwntb_setup() {
    // Basic supports
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption'));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('custom-logo');

    // Editor color palette (matching PWNU colors)
    add_theme_support('editor-color-palette', array(
        array('name' => __('Green','pwntb'), 'slug' => 'pwntb-green', 'color' => '#0b5f3b'),
        array('name' => __('Accent','pwntb'), 'slug' => 'pwntb-accent', 'color' => '#f59e0b'),
        array('name' => __('Dark','pwntb'), 'slug' => 'pwntb-dark', 'color' => '#222222'),
    ));

    // Image sizes
    add_image_size('pwntb-hero', 1600, 700, true);
    add_image_size('pwntb-thumb', 400, 260, true);

    // Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'pwntb'),
        'footer'  => __('Footer Menu', 'pwntb'),
    ));

    // Widget areas
    register_sidebar(array(
        'name' => __('Sidebar', 'pwntb'),
        'id' => 'sidebar-1',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Footer Widget', 'pwntb'),
        'id' => 'footer-1',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
}
add_action('after_setup_theme', 'pwntb_setup');
