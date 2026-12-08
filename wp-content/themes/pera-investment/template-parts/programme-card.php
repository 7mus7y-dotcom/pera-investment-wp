<?php
$post_id = get_the_ID();
$image_id = (int) get_post_meta($post_id, 'hero_image', true);
$flag_id = (int) get_post_meta($post_id, 'svg_flag', true);
$visa_type = empty($args['residency']) ? '' : get_post_meta($post_id, 'visa_type', true);
$excerpt = wp_strip_all_tags(get_the_excerpt($post_id));
$facts = array_filter(array(
    array(__('Minimum investment', 'pera-investment'), trim((string) get_post_meta($post_id, 'minimum_requirement', true))),
    array(__('Processing time', 'pera-investment'), trim((string) get_post_meta($post_id, 'processing_time', true))),
), static function ($fact) {
    return $fact[1] !== '';
});
?>
<article class="feature-card pi-programme-card">
    <a class="pi-programme-card-link" href="<?php the_permalink(); ?>">
        <?php if ($image_id) : ?>
            <?php echo wp_get_attachment_image($image_id, 'medium_large', false, array('class' => 'pi-programme-card-image', 'alt' => '')); ?>
        <?php endif; ?>
        <div class="pi-programme-card-body">
            <header class="pi-programme-card-heading">
                <?php if ($flag_id) : ?>
                    <?php echo wp_get_attachment_image($flag_id, 'thumbnail', false, array('class' => 'pi-programme-flag', 'alt' => '')); ?>
                <?php endif; ?>
                <h3><?php the_title(); ?></h3>
            </header>
            <?php if ($visa_type !== '') : ?>
                <p class="pi-programme-card-visa"><?php echo esc_html($visa_type); ?></p>
            <?php endif; ?>
            <?php if ($excerpt !== '') : ?>
                <p><?php echo esc_html($excerpt); ?></p>
            <?php endif; ?>
            <?php if ($facts) : ?>
                <dl class="pi-programme-card-facts">
                    <?php foreach ($facts as list($label, $value)) : ?>
                        <div>
                            <dt><?php echo esc_html($label); ?></dt>
                            <dd><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
        </div>
    </a>
</article>
