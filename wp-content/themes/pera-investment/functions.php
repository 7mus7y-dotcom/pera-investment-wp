<?php

add_action('after_setup_theme', static function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('style', 'script'));
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'primary' => __('Main menu', 'pera-investment'),
        'footer-programmes' => __('Footer programmes', 'pera-investment'),
        'footer-company' => __('Footer company links', 'pera-investment'),
    ));
});

add_action('wp_enqueue_scripts', static function () {
    $root = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    wp_enqueue_style('pera-investment', get_stylesheet_uri(), array(), (string) filemtime($root . '/style.css'));

    wp_enqueue_style('pera-investment-navigation', $uri . '/assets/navigation.css', array('pera-investment'), (string) filemtime($root . '/assets/navigation.css'));
    wp_enqueue_script('pera-investment-navigation', $uri . '/assets/navigation.js', array(), (string) filemtime($root . '/assets/navigation.js'), true);
});

/**
 * Render existing ACF textarea contents, including stored lists and headings.
 */
function pera_investment_programme_markup($value) {
    $value = trim((string) $value);
    return wp_kses_post(wpautop($value));
}


function pera_investment_nav_url($path) {
    $url = home_url($path);
    return function_exists('pera_ml_url') ? pera_ml_url($url) : $url;
}

function pera_investment_nav_label($label, $key) {
    return function_exists('pera_ml_ui') ? pera_ml_ui($label, 'theme.navigation.' . $key) : $label;
}

/**
 * Use an assigned WordPress menu, or provide Pera Investment links on a fresh theme.
 */
function pera_investment_nav_list($location, $class, array $links) {
    if (has_nav_menu($location)) {
        wp_nav_menu(array(
            'theme_location' => $location,
            'container' => false,
            'menu_class' => $class,
            'fallback_cb' => false,
        ));
        return;
    }

    printf('<ul class="%s">', esc_attr($class));
    foreach ($links as $link) {
        printf('<li><a href="%s">%s</a></li>', esc_url(pera_investment_nav_url($link[0])), esc_html($link[1]));
    }
    echo '</ul>';
}

function pera_investment_programme_links() {
    return array(
        array('/citizenship/', pera_investment_nav_label(__('Citizenship', 'pera-investment'), 'citizenship')),
        array('/residency/', pera_investment_nav_label(__('Residency', 'pera-investment'), 'residency')),
    );
}

function pera_investment_company_links() {
    return array(
        array('/about-us/', pera_investment_nav_label(__('About us', 'pera-investment'), 'about')),
        array('/contact-us/', pera_investment_nav_label(__('Contact us', 'pera-investment'), 'contact')),
    );
}

require_once __DIR__ . '/inc/home-featured-programmes.php';

/**
 * Site logo with a bundled Pera Investment wordmark as the default.
 */
function pera_investment_site_logo($variant = 'navy') {
    $site_name = get_bloginfo('name');
    $logo_id = (int) get_theme_mod('custom_logo');
    if ($logo_id) {
        $logo = wp_get_attachment_image($logo_id, 'full', false, array(
            'class' => 'pi-site-logo',
            'alt' => $site_name,
        ));
        if ($logo) {
            return $logo;
        }
    }

    $asset = $variant === 'white' ? 'pera-investment-white.svg' : 'pera-investment-navy.svg';
    return sprintf(
        '<img class="pi-site-logo" src="%s" alt="%s" width="1080" height="643">',
        esc_url(get_theme_file_uri('/logos-icons/' . $asset)),
        esc_attr($site_name)
    );
}
