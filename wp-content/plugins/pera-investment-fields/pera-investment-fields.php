<?php
/**
 * Plugin Name: Pera Investment Programme Fields
 * Description: Registers Citizenship and Residency and provides their native programme field editor.
 * Version: 0.1.0
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/post-types.php';
require_once __DIR__ . '/enquiries.php';
require_once __DIR__ . '/programme-seo.php';

function pera_investment_field_schema($post_type) {
    static $schema;
    if ($schema === null) {
        $schema = require __DIR__ . '/fields.php';
    }
    if (!isset($schema[$post_type])) {
        return array();
    }

    return $schema[$post_type] + array(
        'seo_title' => array('SEO title', 'text'),
        'seo_meta_description' => array('SEO meta description', 'plain-textarea'),
        'seo_faq_v2' => array('SEO FAQ', 'plain-textarea'),
    );
}

add_action('add_meta_boxes', static function ($post_type) {
    if (pera_investment_field_schema($post_type)) {
        remove_meta_box('postcustom', $post_type, 'normal');
        add_meta_box('pera-investment-fields', 'Programme fields', 'pera_investment_render_fields', $post_type);
    }
});

add_action('admin_enqueue_scripts', static function ($hook) {
    if (in_array($hook, array('post.php', 'post-new.php'), true) &&
        pera_investment_field_schema(get_current_screen()->post_type ?? '')) {
        wp_enqueue_media();
        wp_enqueue_script('pera-investment-fields', plugins_url('media.js', __FILE__), array('media-editor'), '0.1.0', true);
    }
});

function pera_investment_render_fields($post) {
    wp_nonce_field('pera_investment_save_fields', 'pera_investment_fields_nonce');
    $section_starts = array(
        'svg_flag' => __('Programme and media', 'pera-investment'),
        'summary_heading' => __('Overview and key facts', 'pera-investment'),
        'In_brief_heading' => __('Benefits and eligibility', 'pera-investment'),
        'in_brief_heading' => __('Benefits and eligibility', 'pera-investment'),
        'options_heading' => __('Investment and application', 'pera-investment'),
        'faq_text_summary' => __('Frequently asked questions', 'pera-investment'),
        'seo_title' => __('Search appearance and structured FAQ', 'pera-investment'),
    );
    echo '<table class="form-table" role="presentation"><tbody>';
    foreach (pera_investment_field_schema($post->post_type) as $key => list($label, $type)) {
        if (isset($section_starts[$key])) {
            printf('<tr><td colspan="2"><h3>%s</h3></td></tr>', esc_html($section_starts[$key]));
        }

        $name = 'pera_investment_fields[' . $key . ']';
        $id = 'pi-field-' . $key;
        $value = get_post_meta($post->ID, $key, true);
        printf('<tr><th scope="row"><label for="%s">%s</label></th><td>', esc_attr($id), esc_html($label));

        if ($type === 'textarea' || $type === 'plain-textarea') {
            printf('<textarea class="large-text" rows="5" id="%s" name="%s">%s</textarea>', esc_attr($id), esc_attr($name), esc_textarea($value));
        } elseif ($type === 'image') {
            printf('<input type="number" min="0" class="small-text" id="%s" name="%s" value="%s"> ', esc_attr($id), esc_attr($name), esc_attr($value));
            printf('<button type="button" class="button" data-pi-media="%s">Choose image</button> ', esc_attr($id));
            printf('<button type="button" class="button" data-pi-clear="%s">Clear</button>', esc_attr($id));
        } else {
            printf('<input type="text" class="regular-text" id="%s" name="%s" value="%s">', esc_attr($id), esc_attr($name), esc_attr($value));
        }

        if ($key === 'seo_faq_v2') {
            echo '<p class="description">' . esc_html__('Enter one Question | Answer pair per line. These rows power the page FAQ and its structured data. Leave blank to display the existing programme FAQ.', 'pera-investment') . '</p>';
        }

        echo '</td></tr>';
    }
    echo '</tbody></table>';
}

add_action('save_post', static function ($post_id, $post) {
    $values = $_POST['pera_investment_fields'] ?? null;
    $nonce = $_POST['pera_investment_fields_nonce'] ?? null;
    if (!is_array($values) || !is_string($nonce) ||
        !wp_verify_nonce(wp_unslash($nonce), 'pera_investment_save_fields') ||
        wp_is_post_revision($post_id) || wp_is_post_autosave($post_id) ||
        !current_user_can('edit_post', $post_id)) {
        return;
    }

    foreach (pera_investment_field_schema($post->post_type) as $key => list(, $type)) {
        if (!isset($values[$key]) || !is_string($values[$key])) {
            continue;
        }

        $raw = wp_unslash($values[$key]);
        // Avoid rewriting any unchanged legacy markup simply because the post was saved.
        $original = (string) get_post_meta($post_id, $key, true);
        if (str_replace(array("\r\n", "\r"), "\n", $raw) === str_replace(array("\r\n", "\r"), "\n", $original)) {
            continue;
        }

        if ($type === 'image') {
            $value = absint($raw);
            if ($value && !wp_attachment_is_image($value)) {
                continue;
            }
        } elseif ($type === 'textarea') {
            $value = wp_kses_post($raw);
        } elseif ($type === 'plain-textarea') {
            $value = sanitize_textarea_field($raw);
        } else {
            $value = sanitize_text_field($raw);
        }

        update_post_meta($post_id, $key, wp_slash($value));
    }
}, 10, 2);
