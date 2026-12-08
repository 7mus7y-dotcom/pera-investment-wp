<?php

defined('ABSPATH') || exit;

add_action('init', static function () {
    register_post_type('pi_enquiry', array(
        'labels' => array(
            'name' => __('Enquiries', 'pera-investment'),
            'singular_name' => __('Enquiry', 'pera-investment'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => false,
        'can_export' => false,
        'menu_icon' => 'dashicons-email',
        'supports' => array('title'),
        'map_meta_cap' => false,
        'capabilities' => array_fill_keys(array(
            'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts',
            'publish_posts', 'read_private_posts', 'delete_posts',
        ), 'manage_options') + array('create_posts' => 'do_not_allow'),
    ));
});

add_action('admin_init', static function () {
    register_setting('general', 'pi_enquiry_recipient', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_email',
        'default' => '',
    ));
    add_settings_field('pi_enquiry_recipient', __('Enquiry notification email', 'pera-investment'), static function () {
        printf('<input id="pi_enquiry_recipient" name="pi_enquiry_recipient" type="email" class="regular-text" value="%s">', esc_attr(get_option('pi_enquiry_recipient')));
        echo '<p class="description">' . esc_html__('Leave blank to save enquiries without sending notifications.', 'pera-investment') . '</p>';
    }, 'general', 'default', array('label_for' => 'pi_enquiry_recipient'));
});

add_action('add_meta_boxes_pi_enquiry', static function () {
    add_meta_box('pi-enquiry-details', __('Enquiry details', 'pera-investment'), static function ($post) {
        printf('<pre style="white-space:pre-wrap;overflow-wrap:anywhere">%s</pre>', esc_html($post->post_content));
        $status = get_post_meta($post->ID, '_pi_mail_status', true);
        printf('<p>%s %s</p>', esc_html__('Email notification', 'pera-investment'), esc_html($status ?: 'pending'));
    }, 'pi_enquiry', 'normal');
});

function pera_investment_enquiry_programme($id) {
    $programme = $id ? get_post($id) : null;
    return $programme && $programme->post_status === 'publish' &&
        in_array($programme->post_type, array('citizenship', 'residency'), true) ? $programme : null;
}

function pera_investment_enquiry_redirect($status, $programme_id) {
    $query = array('enquiry' => $status);
    if ($programme_id) {
        $query['programme'] = $programme_id;
    }

    wp_safe_redirect(add_query_arg($query, home_url('/contact-us/')) . '#enquiry-form', 303);
    exit;
}

function pera_investment_handle_enquiry() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_die(esc_html__('Submit the enquiry form to continue.', 'pera-investment'), '', array('response' => 405));
    }

    $input = static function ($key) {
        return isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
    };

    $programme = pera_investment_enquiry_programme(absint($input('programme')));
    $programme_id = $programme ? $programme->ID : 0;
    if (!wp_verify_nonce($input('pi_enquiry_nonce'), 'pi_enquiry')) {
        pera_investment_enquiry_redirect('expired', $programme_id);
    }
    if ($input('website') !== '') {
        pera_investment_enquiry_redirect('received', $programme_id);
    }

    $name = sanitize_text_field($input('name'));
    $email = sanitize_email($input('email'));
    $phone = sanitize_text_field($input('phone'));
    $contact_method = sanitize_text_field($input('contact_method'));
    $residence = sanitize_text_field($input('residence'));
    $nationality = sanitize_text_field($input('nationality'));
    $message = sanitize_textarea_field($input('message'));

    if ($name === '' || !is_email($email) || $phone === '' || $residence === '' || $nationality === '' ||
        $message === '' || $input('consent') !== '1' || !in_array($contact_method, array('Phone', 'WhatsApp', 'Telegram', 'Email'), true) ||
        mb_strlen($name) > 120 || strlen($email) > 254 || mb_strlen($phone) > 40 || mb_strlen($residence) > 100 ||
        mb_strlen($nationality) > 100 || mb_strlen($message) > 4000) {
        pera_investment_enquiry_redirect('invalid', $programme_id);
    }

    $limit_key = 'pi_enquiry_' . hash_hmac('sha256', strtolower($email), wp_salt('nonce'));
    if (get_transient($limit_key)) {
        pera_investment_enquiry_redirect('limited', $programme_id);
    }

    $programme_title = $programme ? sanitize_text_field(get_the_title($programme)) : 'General enquiry';
    $details = implode("\n", array(
        'Programme: ' . $programme_title,
        'Programme URL: ' . ($programme ? get_permalink($programme) : ''),
        'Name: ' . $name,
        'Email: ' . $email,
        'Phone: ' . $phone,
        'Preferred contact method: ' . $contact_method,
        'Country of residence: ' . $residence,
        'Nationality: ' . $nationality,
        'Consent to contact: Yes',
        '',
        $message,
    ));
    $enquiry_id = wp_insert_post(wp_slash(array(
        'post_type' => 'pi_enquiry',
        'post_status' => 'private',
        'post_title' => $programme_title . ' · ' . wp_date('Y-m-d H:i'),
        'post_content' => $details,
        'meta_input' => array('_pi_programme_id' => $programme_id, '_pi_mail_status' => 'pending'),
    )), true);
    if (!$enquiry_id || is_wp_error($enquiry_id)) {
        pera_investment_enquiry_redirect('failed', $programme_id);
    }

    set_transient($limit_key, 1, MINUTE_IN_SECONDS);
    $recipient = get_option('pi_enquiry_recipient');
    $mail_status = 'not configured';
    if (is_email($recipient)) {
        $subject = '[Pera Investment] ' . $programme_title;
        $mail_status = wp_mail($recipient, $subject, $details, array('Reply-To: ' . $email))
            ? 'accepted by mail transport'
            : 'failed';
    }
    update_post_meta($enquiry_id, '_pi_mail_status', $mail_status);

    pera_investment_enquiry_redirect('received', $programme_id);
}
add_action('admin_post_pi_enquiry', 'pera_investment_handle_enquiry');
add_action('admin_post_nopriv_pi_enquiry', 'pera_investment_handle_enquiry');
