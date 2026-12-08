<?php
/**
 * Read editorial content from the original Bricks page without loading Bricks.
 * Used only while the corresponding native editor is empty.
 */
function pera_investment_legacy_static_copy($page_id) {
    $elements = get_post_meta($page_id, '_bricks_page_content_2', true);
    if (!is_array($elements)) {
        return;
    }

    $page_title = trim(wp_strip_all_tags(get_the_title($page_id)));
    foreach ($elements as $element) {
        if (!is_array($element)) {
            continue;
        }

        $settings = $element['settings'] ?? array();
        $type = $element['name'] ?? '';
        $text = $settings['text'] ?? '';
        $text = is_string($text) ? trim($text) : '';

        switch ($type) {
            case 'heading':
                if ($text === '' || $text === '{post_title}' || trim(wp_strip_all_tags($text)) === $page_title) {
                    break;
                }
                $tag = $settings['tag'] ?? 'h2';
                $tag = in_array($tag, array('h2', 'h3', 'h4', 'h5', 'h6'), true) ? $tag : 'h2';
                printf('<%1$s>%2$s</%1$s>', $tag, wp_kses_post($text));
                break;

            case 'text':
            case 'rich-text':
            case 'text-basic':
                if ($text !== '') {
                    echo wp_kses_post(wpautop($text));
                }
                break;

            case 'image':
                $image = $settings['image'] ?? array();
                $image_id = absint($image['id'] ?? 0);
                $image_html = $image_id ? wp_get_attachment_image($image_id, 'medium_large') : '';
                if ($image_html) {
                    echo '<figure>' . $image_html . '</figure>';
                }
                break;

            case 'button':
                $link = $settings['link'] ?? array();
                $url = isset($link['postId']) ? get_permalink(absint($link['postId'])) : ($link['url'] ?? '');
                // The new About layout has its own navigation. Old local anchors may refer to removed sections.
                if ($text !== '' && is_string($url) && $url !== '' && $url[0] !== '#' && esc_url($url) !== '') {
                    printf('<p><a href="%s">%s</a></p>', esc_url($url), esc_html(wp_strip_all_tags($text)));
                }
                break;

            case 'tabs':
                foreach (($settings['tabs'] ?? array()) as $tab) {
                    $title = $tab['title'] ?? '';
                    $content = $tab['content'] ?? '';
                    if (is_string($title) && trim($title) !== '') {
                        printf('<h3>%s</h3>', esc_html(wp_strip_all_tags($title)));
                    }
                    if (is_string($content) && trim($content) !== '') {
                        echo wp_kses_post(wpautop($content));
                    }
                }
                break;
        }
    }
}
