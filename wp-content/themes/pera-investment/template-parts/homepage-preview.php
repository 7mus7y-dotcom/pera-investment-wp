<?php
$hero_id = (int) get_post_thumbnail_id(get_queried_object_id());
$groups = array(
    'citizenship' => array(
        'heading' => __('Citizenship by investment', 'pera-investment'),
        'button' => __('Explore citizenship', 'pera-investment'),
        'archive' => __('View all citizenship programmes', 'pera-investment'),
    ),
    'residency' => array(
        'heading' => __('Residency by investment', 'pera-investment'),
        'button' => __('Explore residency', 'pera-investment'),
        'archive' => __('View all residency programmes', 'pera-investment'),
    ),
);

get_header();
?>
<main class="pi-home-preview">
    <section class="pi-hero">
        <?php if ($hero_id) : ?>
            <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager')); ?>
        <?php endif; ?>
        <div class="pi-wrap pi-hero-content">
            <h1><?php esc_html_e('Citizenship and residency by investment', 'pera-investment'); ?></h1>
            <p class="pi-lead"><?php esc_html_e('Compare programmes by country and speak with Pera Investment about the options that fit your plans.', 'pera-investment'); ?></p>
            <div class="pi-actions">
                <?php foreach ($groups as $programme_type => $group) : ?>
                    <a class="btn btn--ghost btn--white" href="#<?php echo esc_attr('preview-' . $programme_type); ?>"><?php echo esc_html($group['button']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <div class="pi-wrap pi-preview-content">
        <div class="pi-preview-groups">
            <?php foreach ($groups as $programme_type => $group) : ?>
                <?php
                $programmes = get_posts(array(
                    'post_type' => $programme_type,
                    'post_status' => 'publish',
                    'posts_per_page' => 3,
                ));
                ?>
                <section class="content-panel-box pi-preview-group" id="<?php echo esc_attr('preview-' . $programme_type); ?>">
                    <h2><?php echo esc_html($group['heading']); ?></h2>
                    <?php if ($programmes) : ?>
                        <div class="pi-preview-cards">
                            <?php foreach ($programmes as $programme) : ?>
                                <?php get_template_part('template-parts/homepage-preview-card', null, array('programme' => $programme)); ?>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <p><?php esc_html_e('No published programmes to show here yet.', 'pera-investment'); ?></p>
                    <?php endif; ?>
                    <a class="pi-preview-archive" href="<?php echo esc_url(pera_investment_nav_url('/' . $programme_type . '/')); ?>">
                        <?php echo esc_html($group['archive']); ?> <span aria-hidden="true">→</span>
                    </a>
                </section>
            <?php endforeach; ?>
        </div>

        <section class="content-panel-box pi-preview-guidance">
            <div>
                <h2><?php esc_html_e('Guidance for your next step', 'pera-investment'); ?></h2>
                <p><?php esc_html_e('Our team can help you compare investment routes, understand the requirements, and prepare for your application.', 'pera-investment'); ?></p>
            </div>
            <a class="btn btn--solid btn--yellow" href="<?php echo esc_url(pera_investment_nav_url('/contact-us/')); ?>"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></a>
        </section>
    </div>
</main>
<?php get_footer(); ?>
