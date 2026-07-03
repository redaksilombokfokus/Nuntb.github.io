<?php
// Theme bootstrap
require_once get_template_directory() . '/pwntb-theme/inc/setup.php';
require_once get_template_directory() . '/pwntb-theme/inc/enqueue.php';
require_once get_template_directory() . '/pwntb-theme/inc/post-types.php';
require_once get_template_directory() . '/pwntb-theme/inc/block-patterns.php';

function pwntb_load_textdomain() {
    load_theme_textdomain('pwntb', get_template_directory() . '/pwntb-theme/languages');
}
add_action('after_setup_theme', 'pwntb_load_textdomain');
