<?php

add_action('add_meta_boxes_page', static function ($post) {
    if ((int) $post->ID !== (int) get_option('page_on_front')) {
        return;
    }

    add_meta_box('pera-home-featured-programmes', __('Featured homepage programmes', 'pera-investment'), static function ($page) {
        wp_nonce_field('pi_save_home_featured', 'pi_home_featured_nonce');
        echo '<p>' . esc_html__('Choose up to three programmes for each group in display order. Automatic programmes fill the remaining spaces after your selections.', 'pera-investment') . '</p>';

        foreach (array('citizenship' => __('Citizenship', 'pera-investment'), 'residency' => __('Residency', 'pera-investment')) as $type => $label) {
            $programme_ids = get_posts(array(
                'post_type' => $type,
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => 'title',
                'order' => 'ASC',
                'fields' => 'ids',
            ));
            $selected_ids = array_values((array) get_post_meta($page->ID, 'pi_featured_' . $type, true));
            echo '<fieldset><legend><strong>' . esc_html($label) . '</strong></legend>';

            for ($slot = 0; $slot < 3; $slot++) {
                $field_id = 'pi-featured-' . $type . '-' . $slot;
                printf('<p><label for="%s">%s</label> <select id="%s" name="pi_home_featured[%s][]">', esc_attr($field_id), esc_html(sprintf(__('Selection %d', 'pera-investment'), $slot + 1)), esc_attr($field_id), esc_attr($type));
                echo '<option value="0">' . esc_html__('Automatic', 'pera-investment') . '</option>';
                foreach ($programme_ids as $programme_id) {
                    printf('<option value="%d"%s>%s</option>', $programme_id, selected($selected_ids[$slot] ?? 0, $programme_id, false), esc_html(get_the_title($programme_id)));
                }
                echo '</select></p>';
            }

            echo '</fieldset>';
        }
    }, 'page');
});

add_action('save_post_page', static function ($post_id) {
    $nonce = $_POST['pi_home_featured_nonce'] ?? null;
    $values = $_POST['pi_home_featured'] ?? null;
    if ((int) $post_id !== (int) get_option('page_on_front') || !is_string($nonce) || !is_array($values) ||
        !wp_verify_nonce(wp_unslash($nonce), 'pi_save_home_featured') ||
        wp_is_post_revision($post_id) || wp_is_post_autosave($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    foreach (array('citizenship', 'residency') as $type) {
        if (!isset($values[$type]) || !is_array($values[$type])) {
            continue;
        }

        $chosen = array();
        foreach (array_slice(array_values($values[$type]), 0, 3) as $input) {
            $programme_id = is_string($input) ? absint($input) : 0;
            if ($programme_id && get_post_type($programme_id) === $type &&
                get_post_status($programme_id) === 'publish' && !in_array($programme_id, $chosen, true)) {
                $chosen[] = $programme_id;
            }
        }
        update_post_meta($post_id, 'pi_featured_' . $type, $chosen);
    }
});
