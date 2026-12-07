<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="pi-header">
    <div class="pi-wrap pi-header-inner">
        <a class="pi-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
        <nav aria-label="<?php esc_attr_e('Primary navigation', 'pera-investment'); ?>">
            <?php foreach (array('citizenship' => 'Citizenship', 'residency' => 'Residency') as $type => $label) : ?>
                <a href="<?php echo esc_url(get_post_type_archive_link($type) ?: home_url("/$type/")); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
