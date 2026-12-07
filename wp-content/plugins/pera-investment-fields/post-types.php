<?php

defined('ABSPATH') || exit;

/**
 * Preserve the public routes and editor settings from Custom Post Type UI.
 */
function pera_investment_register_programme_post_types() {
    $programmes = array(
        'citizenship' => array('Citizenship', 'Citizenships', 5),
        'residency' => array('Residency', 'Residencies', 6),
    );

    foreach ($programmes as $type => list($singular, $plural, $position)) {
        // Allow the existing registration to own the post type during handover.
        if (post_type_exists($type)) {
            continue;
        }

        register_post_type($type, array(
            'label' => $plural,
            'labels' => array(
                'name' => $plural,
                'singular_name' => $singular,
                'menu_name' => $singular,
                'all_items' => "All $plural",
                'add_new' => 'Add new',
                'add_new_item' => "Add new $singular",
                'edit_item' => "Edit $singular",
                'new_item' => "New $singular",
                'view_item' => "View $singular",
                'view_items' => "View $plural",
                'search_items' => "Search $plural",
                'not_found' => "No $plural found",
                'not_found_in_trash' => "No $plural found in trash",
                'parent_item_colon' => "Parent $singular:",
                'featured_image' => "Featured image for this $singular",
                'set_featured_image' => "Set featured image for this $singular",
                'remove_featured_image' => "Remove featured image for this $singular",
                'use_featured_image' => "Use as featured image for this $singular",
                'archives' => "$singular archives",
                'insert_into_item' => "Insert into $singular",
                'uploaded_to_this_item' => "Uploaded to this $singular",
                'filter_items_list' => "Filter $plural list",
                'items_list_navigation' => "$plural list navigation",
                'items_list' => "$plural list",
                'attributes' => "$plural attributes",
                'name_admin_bar' => $singular,
                'item_published' => "$singular published",
                'item_published_privately' => "$singular published privately.",
                'item_reverted_to_draft' => "$singular reverted to draft.",
                'item_trashed' => "$singular trashed.",
                'item_scheduled' => "$singular scheduled",
                'item_updated' => "$singular updated.",
            ),
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_nav_menus' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'delete_with_user' => false,
            'has_archive' => true,
            'exclude_from_search' => false,
            'capability_type' => 'post',
            'hierarchical' => false,
            'can_export' => false,
            'rewrite' => array('slug' => $type, 'with_front' => true),
            'query_var' => true,
            'menu_position' => $position,
            'menu_icon' => 'dashicons-admin-site',
            'supports' => array('title', 'thumbnail', 'excerpt', 'custom-fields'),
            'taxonomies' => array('category'),
        ));
    }
}

add_action('init', 'pera_investment_register_programme_post_types', 20);

add_filter('enter_title_here', static function ($placeholder, $post) {
    $titles = array(
        'citizenship' => 'Add Citizenship',
        'residency' => 'Add Residency',
    );

    return $titles[$post->post_type] ?? $placeholder;
}, 10, 2);
