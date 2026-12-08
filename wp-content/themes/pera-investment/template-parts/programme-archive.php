<?php
$is_residency = is_post_type_archive('residency');
$title = $is_residency
    ? __('Residency by investment', 'pera-investment')
    : __('Citizenship by investment', 'pera-investment');
$intro = $is_residency
    ? __('Explore residency programmes by country, visa type, investment requirement, and processing time.', 'pera-investment')
    : __('Explore citizenship programmes by country, investment requirement, and processing time.', 'pera-investment');

get_header();
?>
<main>
    <section class="pi-archive-hero">
        <div class="pi-wrap">
            <h1><?php echo esc_html($title); ?></h1>
            <p><?php echo esc_html($intro); ?></p>
            <?php if (have_posts()) : ?>
                <a class="btn btn--solid btn--yellow" href="#programmes"><?php esc_html_e('See programmes', 'pera-investment'); ?></a>
            <?php endif; ?>
        </div>
    </section>
    <section class="pi-wrap pi-archive-content" id="programmes" aria-labelledby="programme-list-title">
        <span id="program"></span>
        <h2 id="programme-list-title"><?php esc_html_e('The programmes', 'pera-investment'); ?></h2>
        <?php if (have_posts()) : ?>
            <div class="pi-programme-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/programme-card', null, array('residency' => $is_residency)); ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(array('mid_size' => 1)); ?>
        <?php else : ?>
            <p><?php esc_html_e('There are no programmes to display right now.', 'pera-investment'); ?></p>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
