<?php
require_once get_theme_file_path('template-parts/static-page-legacy.php');
get_header();
?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <?php $is_about = get_post_field('post_name', get_the_ID()) === 'about-us'; ?>
        <?php $hero_id = (int) get_post_thumbnail_id(get_the_ID()); ?>
        <section class="pi-archive-hero">
            <?php if ($hero_id) : ?>
                <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high')); ?>
            <?php endif; ?>
            <div class="pi-wrap"><h1><?php the_title(); ?></h1></div>
        </section>
        <div class="pi-wrap pi-content">
            <article class="content-panel-box pi-card">
                <?php if (trim((string) get_post_field('post_content', get_the_ID())) !== '') : ?>
                    <?php the_content(); ?>
                <?php else : ?>
                    <?php pera_investment_legacy_static_copy(get_the_ID()); ?>
                <?php endif; ?>
            </article>
            <?php if ($is_about) : ?>
                <section class="content-panel-box pi-card" aria-labelledby="pi-about-contact">
                    <h2 id="pi-about-contact"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></h2>
                    <a class="btn btn--solid btn--yellow" href="<?php echo esc_url(pera_investment_nav_url('/contact-us/')); ?>"><?php esc_html_e('Contact us', 'pera-investment'); ?></a>
                </section>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
