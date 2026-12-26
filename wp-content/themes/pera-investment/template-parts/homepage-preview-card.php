<?php
$programme = $args['programme'];
$post_id = $programme->ID;
$is_residency = $programme->post_type === 'residency';
$image_id = (int) get_post_meta($post_id, 'hero_image', true);
$flag_id = (int) get_post_meta($post_id, 'svg_flag', true);
$facts = array(
    'minimum_requirement' => __('Minimum investment', 'pera-investment'),
    'processing_time' => $is_residency ? __('Processing time', 'pera-investment') : __('Time to citizenship', 'pera-investment'),
);
$visa_type = $is_residency ? trim((string) get_post_meta($post_id, 'visa_type', true)) : '';
$values = array();
foreach ($facts as $key => $label) {
    $value = trim((string) get_post_meta($post_id, $key, true));
    if ($value !== '') {
        $values[] = array($label, $value);
    }
}
?>
<article class="pi-preview-card">
    <a href="<?php echo esc_url(get_permalink($programme)); ?>" class="pi-preview-card-link">
        <?php if ($image_id) : ?>
            <?php echo wp_get_attachment_image($image_id, 'medium', false, array('class' => 'pi-preview-card-image', 'alt' => '', 'loading' => 'lazy')); ?>
        <?php endif; ?>
        <div class="pi-preview-card-copy">
            <h3>
                <?php if ($flag_id) : ?>
                    <?php echo wp_get_attachment_image($flag_id, 'thumbnail', false, array('class' => 'pi-programme-flag', 'alt' => '')); ?>
                <?php endif; ?>
                <?php echo esc_html(get_the_title($programme)); ?>
            </h3>
            <?php if ($visa_type !== '') : ?>
                <p class="pi-preview-visa"><?php echo esc_html($visa_type); ?></p>
            <?php endif; ?>
            <?php if ($values) : ?>
                <dl>
                    <?php foreach ($values as list($label, $value)) : ?>
                        <div>
                            <dt><?php echo esc_html($label); ?></dt>
                            <dd><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
        </div>
        <span class="pi-preview-arrow" aria-hidden="true">→</span>
    </a>
</article>
