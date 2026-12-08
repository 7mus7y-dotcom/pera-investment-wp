<?php
$fields = array(
    'name' => array(__('Full name', 'pera-investment'), 'text', 'name', 120),
    'email' => array(__('Email', 'pera-investment'), 'email', 'email', 254),
    'phone' => array(__('Phone, including country code', 'pera-investment'), 'tel', 'tel', 40),
    'residence' => array(__('Country of residence', 'pera-investment'), 'text', 'country-name', 100),
    'nationality' => array(__('Nationality', 'pera-investment'), 'text', 'off', 100),
);
?>
<form class="pi-enquiry-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="pi_enquiry">
    <input type="hidden" name="programme" value="<?php echo esc_attr($args['programme_id']); ?>">
    <?php wp_nonce_field('pi_enquiry', 'pi_enquiry_nonce', false); ?>
    <div hidden><label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
    <?php foreach ($fields as $key => list($label, $type, $autocomplete, $length)) : ?>
        <div>
            <label for="pi-enquiry-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <input id="pi-enquiry-<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" type="<?php echo esc_attr($type); ?>"
                autocomplete="<?php echo esc_attr($autocomplete); ?>" maxlength="<?php echo esc_attr($length); ?>" required>
        </div>
    <?php endforeach; ?>
    <div>
        <label for="pi-enquiry-method"><?php esc_html_e('Preferred contact method', 'pera-investment'); ?></label>
        <select id="pi-enquiry-method" name="contact_method" required>
            <option value=""><?php esc_html_e('Select a contact method', 'pera-investment'); ?></option>
            <option value="Phone"><?php esc_html_e('Phone', 'pera-investment'); ?></option>
            <option value="WhatsApp">WhatsApp</option>
            <option value="Telegram">Telegram</option>
            <option value="Email"><?php esc_html_e('Email', 'pera-investment'); ?></option>
        </select>
    </div>
    <div class="pi-enquiry-wide">
        <label for="pi-enquiry-message"><?php esc_html_e('How can we help?', 'pera-investment'); ?></label>
        <textarea id="pi-enquiry-message" name="message" rows="5" maxlength="4000" required></textarea>
    </div>
    <div class="pi-enquiry-wide">
        <label class="pi-enquiry-consent">
            <input type="checkbox" name="consent" value="1" required>
            <?php esc_html_e('I agree to be contacted about my enquiry.', 'pera-investment'); ?>
        </label>
        <a href="<?php echo esc_url(pera_investment_nav_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy policy', 'pera-investment'); ?></a>
    </div>
    <div class="pi-enquiry-wide"><button class="btn btn--solid btn--yellow" type="submit"><?php esc_html_e('Send enquiry', 'pera-investment'); ?></button></div>
</form>
