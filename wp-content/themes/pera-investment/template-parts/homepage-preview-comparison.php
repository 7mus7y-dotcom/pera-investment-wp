<?php
$type = $args['type'];
$programmes = $args['programmes'];
$columns = $type === 'residency' ? array('visa_type' => __('Visa type', 'pera-investment')) : array();
$columns['minimum_requirement'] = __('Minimum investment', 'pera-investment');
$columns['processing_time'] = __('Processing time', 'pera-investment');

usort($programmes, static function ($first, $second) {
    return strnatcasecmp($first->post_title, $second->post_title);
});
?>
<section class="pi-preview-comparison" id="<?php echo esc_attr('compare-' . $type); ?>">
    <h3 id="<?php echo esc_attr('comparison-title-' . $type); ?>"><?php echo esc_html($args['heading']); ?></h3>
    <?php if ($programmes) : ?>
        <div class="pi-preview-table-scroll" role="region" tabindex="0" aria-labelledby="<?php echo esc_attr('comparison-title-' . $type); ?>">
            <table aria-labelledby="<?php echo esc_attr('comparison-title-' . $type); ?>">
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e('Country', 'pera-investment'); ?></th>
                        <?php foreach ($columns as $label) : ?>
                            <th scope="col"><?php echo esc_html($label); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($programmes as $programme) : ?>
                        <tr>
                            <th scope="row"><a href="<?php echo esc_url(get_permalink($programme)); ?>"><?php echo esc_html(get_the_title($programme)); ?></a></th>
                            <?php foreach ($columns as $key => $label) : ?>
                                <?php $value = trim((string) get_post_meta($programme->ID, $key, true)); ?>
                                <td><?php echo esc_html($value !== '' ? $value : '—'); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <p><?php esc_html_e('No published programmes to compare yet.', 'pera-investment'); ?></p>
    <?php endif; ?>
</section>
