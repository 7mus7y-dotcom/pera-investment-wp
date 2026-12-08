<?php

defined('ABSPATH') || exit;

add_filter('pre_get_document_title', static function ($title) {
    if ($title !== '' || !is_singular(array('citizenship', 'residency'))) {
        return $title;
    }

    $custom_title = sanitize_text_field(get_post_meta(get_queried_object_id(), 'seo_title', true));
    return esc_html($custom_title);
});

add_action('wp_head', static function () {
    if (!is_singular(array('citizenship', 'residency'))) {
        return;
    }

    $post_id = get_queried_object_id();
    $description = sanitize_text_field(get_post_meta($post_id, 'seo_meta_description', true));
    if ($description === '' && has_excerpt($post_id)) {
        $description = sanitize_text_field(get_the_excerpt($post_id));
    }

    if ($description !== '') {
        printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($description));
    }
});

function pera_investment_parse_programme_faq($source) {
    $rows = array();

    foreach (preg_split('/\r\n|\r|\n/', (string) $source) as $line) {
        $parts = explode('|', $line, 2);
        $question = sanitize_text_field($parts[0]);
        $answer = sanitize_text_field($parts[1] ?? '');
        if ($question !== '' && $answer !== '') {
            $rows[] = array($question, $answer);
        }
    }

    return $rows;
}
