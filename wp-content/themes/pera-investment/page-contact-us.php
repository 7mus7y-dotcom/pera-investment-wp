<?php
$contact_page_id = get_queried_object_id();
$programme = null;
if (function_exists('pera_investment_enquiry_programme') && isset($_GET['programme']) && is_string($_GET['programme'])) {
    $programme = pera_investment_enquiry_programme(absint(wp_unslash($_GET['programme'])));
}
$status = isset($_GET['enquiry']) && is_string($_GET['enquiry']) ? sanitize_key(wp_unslash($_GET['enquiry'])) : '';
$messages = array(
    'received' => __('Thank you. We’ve received your enquiry.', 'pera-investment'),
    'invalid' => __('Check the required fields and submit the form again.', 'pera-investment'),
    'expired' => __('The form expired. Please submit it again.', 'pera-investment'),
    'limited' => __('Please wait one minute before sending another enquiry.', 'pera-investment'),
    'failed' => __('We couldn’t save your enquiry. Please try again.', 'pera-investment'),
);

$hero_id = (int) get_post_thumbnail_id($contact_page_id);
get_header();
?>
<main>
    <section class="pi-archive-hero">
        <?php if ($hero_id) : ?>
            <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high')); ?>
        <?php endif; ?>
        <div class="pi-wrap">
            <h1><?php echo esc_html(get_the_title($contact_page_id)); ?></h1>
            <p><?php esc_html_e('Speak with our team about your citizenship or residency options.', 'pera-investment'); ?></p>
        </div>
    </section>
    <div class="pi-wrap pi-contact-layout">
        <section class="content-panel-box" id="enquiry-form" aria-labelledby="enquiry-form-title">
            <h2 id="enquiry-form-title"><?php esc_html_e('Send an enquiry', 'pera-investment'); ?></h2>
            <?php if ($programme) : ?>
                <p><?php printf(esc_html__('Programme: %s', 'pera-investment'), esc_html(get_the_title($programme))); ?></p>
            <?php endif; ?>
            <?php if (isset($messages[$status])) : ?>
                <p class="pi-enquiry-notice" role="<?php echo $status === 'received' ? 'status' : 'alert'; ?>"><?php echo esc_html($messages[$status]); ?></p>
            <?php endif; ?>
            <?php if (function_exists('pera_investment_enquiry_programme') && $status !== 'received') : ?>
                <?php get_template_part('template-parts/enquiry-form', null, array('programme_id' => $programme ? $programme->ID : 0)); ?>
            <?php elseif (!function_exists('pera_investment_enquiry_programme')) : ?>
                <p><?php esc_html_e('The enquiry form is currently unavailable.', 'pera-investment'); ?></p>
            <?php endif; ?>
        </section>
        <aside aria-labelledby="contact-programmes-title">
            <h2 id="contact-programmes-title"><?php esc_html_e('Explore programmes', 'pera-investment'); ?></h2>
            <?php foreach (pera_investment_programme_links() as list($path, $label)) : ?>
                <a class="feature-card pi-contact-card" href="<?php echo esc_url(pera_investment_nav_url($path)); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </aside>
    </div>
</main>
<?php get_footer(); ?>
