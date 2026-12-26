<?php
if (isset($_GET['homepage-preview']) && $_GET['homepage-preview'] === '1') {
    add_filter('wp_robots', 'wp_robots_no_robots');
    get_template_part('template-parts/homepage-preview');
    return;
}

$hero_id = (int) get_post_thumbnail_id(get_queried_object_id());
$programme_groups = array(
    'residency' => array(__('Residency by investment', 'pera-investment'), '/residency/'),
    'citizenship' => array(__('Citizenship by investment', 'pera-investment'), '/citizenship/'),
);

get_header();
?>
<main>
    <section class="pi-hero">
        <?php if ($hero_id) : ?>
            <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high')); ?>
        <?php endif; ?>
        <div class="pi-wrap pi-hero-content">
            <h1><?php esc_html_e('Citizenship and residency by investment', 'pera-investment'); ?></h1>
            <p class="pi-lead"><?php esc_html_e('Explore programmes by country and speak with Pera Investment about the options that fit your plans.', 'pera-investment'); ?></p>
            <div class="pi-actions">
                <?php foreach ($programme_groups as list($label, $path)) : ?>
                    <a class="btn btn--ghost btn--white" href="<?php echo esc_url(pera_investment_nav_url($path)); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <div class="pi-wrap pi-home-sections">
        <?php foreach ($programme_groups as $type => list($label, $path)) : ?>
            <?php
            $programmes = new WP_Query(array(
                'post_type' => $type,
                'post_status' => 'publish',
                'posts_per_page' => 3,
                'no_found_rows' => true,
            ));
            if (!$programmes->have_posts()) {
                continue;
            }
            ?>
            <section class="pi-home-programmes" id="<?php echo esc_attr('home-' . $type); ?>" aria-labelledby="<?php echo esc_attr('home-title-' . $type); ?>">
                <header class="pi-home-section-header">
                    <h2 id="<?php echo esc_attr('home-title-' . $type); ?>"><?php echo esc_html($label); ?></h2>
                    <a href="<?php echo esc_url(pera_investment_nav_url($path)); ?>">
                        <?php echo esc_html($type === 'residency' ? __('All residency programmes', 'pera-investment') : __('All citizenship programmes', 'pera-investment')); ?>
                    </a>
                </header>
                <div class="pi-programme-grid">
                    <?php while ($programmes->have_posts()) : $programmes->the_post(); ?>
                        <?php get_template_part('template-parts/programme-card', null, array('residency' => $type === 'residency')); ?>
                    <?php endwhile; ?>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
        <?php endforeach; ?>

        <section class="content-panel-box pi-home-section-header">
            <h2><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></h2>
            <a class="btn btn--solid btn--yellow" href="<?php echo esc_url(pera_investment_nav_url('/contact-us/')); ?>"><?php esc_html_e('Contact us', 'pera-investment'); ?></a>
        </section>
    </div>
</main>
<?php get_footer(); ?>
