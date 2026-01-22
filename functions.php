<?php

function wp_theme_scripts() {
    wp_enqueue_script('main-js', get_template_directory_uri() . 'assets/js/main.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'wp_theme_scripts');
