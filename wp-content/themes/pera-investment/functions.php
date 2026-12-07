<?php

add_action('after_setup_theme', static function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('style', 'script'));
});

add_action('wp_enqueue_scripts', static function () {
    $stylesheet_modified = filemtime(get_stylesheet_directory() . '/style.css');
    wp_enqueue_style('pera-investment', get_stylesheet_uri(), array(), (string) $stylesheet_modified);
});

/**
 * Render existing ACF textarea contents, including stored lists and headings.
 */
function pera_investment_programme_markup($value) {
    $value = trim((string) $value);
    return wp_kses_post(wpautop($value));
}
