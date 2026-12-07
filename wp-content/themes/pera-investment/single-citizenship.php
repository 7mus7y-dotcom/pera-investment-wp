<?php
get_header();

while (have_posts()) :
    the_post();
    $post_id = get_the_ID();
    $field = static function ($name) use ($post_id) {
        return function_exists('get_field') ? get_field($name, $post_id) : '';
    };
    $hero = $field('hero_image');
    $hero_id = is_array($hero) ? (int) ($hero['ID'] ?? 0) : (int) $hero;
    $facts = array(
        'visa_free_countries' => __('Visa-free countries', 'pera-investment'),
        'minimum_requirement' => __('Minimum investment', 'pera-investment'),
        'processing_time' => __('Time to citizenship', 'pera-investment'),
    );
    $sections = array(
        array('benefits', $field('In_brief_heading') ?: __('Benefits', 'pera-investment'), '', $field('In_brief_text')),
        array('eligibility', $field('Who_can_get_it_heading') ?: __('Eligibility', 'pera-investment'), '', $field('Who_can_get_it_text')),
        array('options', $field('options_heading') ?: __('Investment options', 'pera-investment'), $field('Options_text_summary'), $field('Options_text')),
        array('process', __('How to apply', 'pera-investment'), $field('onboarding_text_summary'), $field('onboarding_process')),
        array('faq', __('Frequently asked questions', 'pera-investment'), $field('faq_text_summary'), $field('faq_text')),
    );
    ?>
    <main>
        <section class="pi-hero">
            <?php if ($hero_id) : ?>
                <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high')); ?>
            <?php endif; ?>
            <div class="pi-wrap pi-hero-content">
                <p><?php esc_html_e('Citizenship by investment', 'pera-investment'); ?></p>
                <h1><?php the_title(); ?></h1>
                <?php if (has_excerpt()) : ?>
                    <p class="pi-lead"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php endif; ?>
                <div class="pi-actions">
                    <a class="pi-button" href="<?php echo esc_url('https://www.perainvestment.com/contact-us/'); ?>"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></a>
                    <?php if ($sections[2][2] || $sections[2][3]) : ?>
                        <a class="pi-button pi-button-outline" href="#options"><?php esc_html_e('See investment options', 'pera-investment'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <div class="pi-wrap pi-content">
            <?php if ($field('summary_heading') || $field('summary_text')) : ?>
                <section class="pi-card">
                    <h2><?php echo esc_html($field('summary_heading') ?: __('Programme summary', 'pera-investment')); ?></h2>
                    <?php echo pera_investment_programme_markup($field('summary_text')); ?>
                </section>
            <?php endif; ?>
            <dl class="pi-facts">
                <?php foreach ($facts as $name => $label) : ?>
                    <?php $value = trim((string) $field($name)); ?>
                    <?php if ($value !== '') : ?>
                        <div class="pi-fact">
                            <dt><?php echo esc_html($label); ?></dt>
                            <dd><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </dl>
            <?php foreach ($sections as list($id, $heading, $summary, $body)) : ?>
                <?php if (trim((string) $summary) === '' && trim((string) $body) === '') { continue; } ?>
                <section id="<?php echo esc_attr($id); ?>" class="pi-card">
                    <h2><?php echo esc_html($heading); ?></h2>
                    <?php echo pera_investment_programme_markup($summary); ?>
                    <?php echo pera_investment_programme_markup($body); ?>
                </section>
            <?php endforeach; ?>
        </div>
    </main>
<?php endwhile;
get_footer();
