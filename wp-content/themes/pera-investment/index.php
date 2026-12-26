<?php
if (is_singular()) {
    $hero_title = get_the_title(get_queried_object_id());
} elseif (is_search()) {
    $hero_title = sprintf(__('Search results for %s', 'pera-investment'), get_search_query(false));
} elseif (is_404()) {
    $hero_title = __('Page not found', 'pera-investment');
} elseif (is_archive()) {
    $hero_title = wp_strip_all_tags(get_the_archive_title());
} else {
    $hero_title = single_post_title('', false) ?: __('Latest posts', 'pera-investment');
}

$hero_id = is_singular() ? (int) get_post_thumbnail_id(get_queried_object_id()) : 0;
get_header();
?>
<main>
    <section class="pi-archive-hero">
        <?php if ($hero_id) : ?>
            <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high')); ?>
        <?php endif; ?>
        <div class="pi-wrap"><h1><?php echo esc_html($hero_title); ?></h1></div>
    </section>
    <div class="pi-wrap pi-content">
        <?php while (have_posts()) : the_post(); ?>
            <article>
                <?php if (is_singular()) : ?>
                    <?php the_content(); ?>
                <?php else : ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    </div>
</main>
<?php get_footer(); ?>
