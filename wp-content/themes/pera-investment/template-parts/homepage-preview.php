<?php
$hero_id = (int) get_post_thumbnail_id(get_queried_object_id());
$uploads = wp_get_upload_dir();
$desktop_hero_url = $uploads['baseurl'] . '/2024/12/Greece-hero-1-1024x379.jpg';
$mobile_hero_url = $uploads['baseurl'] . '/2025/01/citizenship-hero-template-430-x-652-px-675x1024.jpg';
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

$published_programmes = array();
foreach (array_keys($groups) as $programme_type) {
    $published_programmes[$programme_type] = get_posts(array(
        'post_type' => $programme_type,
        'post_status' => 'publish',
        'posts_per_page' => -1,
    ));
}

$front_page_id = (int) get_option('page_on_front');
$about_page = get_page_by_path('about-us');
$team_image_id = $about_page ? (int) get_post_thumbnail_id($about_page) : 0;

get_header();
?>
<main class="pi-home-preview">
    <section class="pi-hero">
        <?php if ($hero_id) : ?>
            <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager')); ?>
        <?php else : ?>
            <picture>
                <source media="(max-width: 640px)" srcset="<?php echo esc_url($mobile_hero_url); ?>">
                <img class="pi-hero-image" src="<?php echo esc_url($desktop_hero_url); ?>" alt="" fetchpriority="high" loading="eager">
            </picture>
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
                $available = array_column($published_programmes[$programme_type], null, 'ID');
                $featured_ids = (array) get_post_meta($front_page_id, 'pi_featured_' . $programme_type, true);
                $featured = array_intersect_key(array_fill_keys(array_map('absint', $featured_ids), null), $available);
                $programmes = array_slice(array_replace($featured, $available), 0, 3);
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

        <section class="content-panel-box pi-preview-info" aria-labelledby="pi-preview-compare">
            <h2 id="pi-preview-compare"><?php esc_html_e('Compare programmes', 'pera-investment'); ?></h2>
            <nav class="pi-preview-comparison-links" aria-label="<?php esc_attr_e('Programme comparison', 'pera-investment'); ?>">
                <a href="#compare-citizenship"><?php esc_html_e('Citizenship', 'pera-investment'); ?></a>
                <a href="#compare-residency"><?php esc_html_e('Residency', 'pera-investment'); ?></a>
            </nav>
            <?php foreach ($groups as $programme_type => $group) : ?>
                <?php get_template_part('template-parts/homepage-preview-comparison', null, array(
                    'type' => $programme_type,
                    'heading' => $group['heading'],
                    'programmes' => $published_programmes[$programme_type],
                )); ?>
            <?php endforeach; ?>
        </section>

        <section class="content-panel-box pi-preview-info" aria-labelledby="pi-preview-benefits">
            <h2 id="pi-preview-benefits"><?php esc_html_e('Why consider a second citizenship or residency?', 'pera-investment'); ?></h2>
            <div class="pi-preview-benefits">
                <div>
                    <h3><?php esc_html_e('A second citizenship', 'pera-investment'); ?></h3>
                    <p><?php esc_html_e('A second citizenship can give you and your family more flexibility over where you travel, live and plan for the long term. The benefits and family eligibility vary by programme.', 'pera-investment'); ?></p>
                </div>
                <div>
                    <h3><?php esc_html_e('A second residency', 'pera-investment'); ?></h3>
                    <p><?php esc_html_e('A residence permit can give you a base abroad for part of the year or for a longer move. Depending on the permit, it may also let you work or study in your chosen country.', 'pera-investment'); ?></p>
                </div>
            </div>
        </section>

        <section class="content-panel-box pi-preview-info pi-preview-why<?php echo $team_image_id ? ' pi-preview-why-with-image' : ''; ?>" aria-labelledby="pi-preview-why-pera">
            <?php if ($team_image_id) : ?>
                <?php echo wp_get_attachment_image($team_image_id, 'large', false, array('class' => 'pi-preview-team-image', 'loading' => 'lazy')); ?>
            <?php endif; ?>
            <div>
                <h2 id="pi-preview-why-pera"><?php esc_html_e('Why Pera Investment?', 'pera-investment'); ?></h2>
                <p><?php esc_html_e('We help you compare investment routes, coordinate with legal advisers and prepare the documents for your application.', 'pera-investment'); ?></p>
                <a href="<?php echo esc_url(pera_investment_nav_url('/about-us/')); ?>"><?php esc_html_e('Meet Pera Investment', 'pera-investment'); ?></a>
            </div>
        </section>

        <section class="content-panel-box pi-preview-info" aria-labelledby="pi-preview-process">
            <h2 id="pi-preview-process"><?php esc_html_e('How we work', 'pera-investment'); ?></h2>
            <ol class="pi-preview-process">
                <li><strong><?php esc_html_e('Discuss your goals', 'pera-investment'); ?></strong><p><?php esc_html_e('Tell us about your plans, budget and who needs to be included.', 'pera-investment'); ?></p></li>
                <li><strong><?php esc_html_e('Compare suitable routes', 'pera-investment'); ?></strong><p><?php esc_html_e('Review the investment requirements and practical differences between the options.', 'pera-investment'); ?></p></li>
                <li><strong><?php esc_html_e('Prepare your application', 'pera-investment'); ?></strong><p><?php esc_html_e('Work with our team and your legal advisers to prepare the next steps.', 'pera-investment'); ?></p></li>
            </ol>
            <a class="btn btn--solid btn--yellow" href="<?php echo esc_url(pera_investment_nav_url('/contact-us/')); ?>"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></a>
        </section>
    </div>
</main>
<?php get_footer(); ?>
