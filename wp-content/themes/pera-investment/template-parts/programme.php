<?php
$programme = get_queried_object();
get_header();

if ($programme instanceof WP_Post && in_array($programme->post_type, array('citizenship', 'residency'), true)) :
    $post_id = $programme->ID;
    $field = static function ($name) use ($post_id) {
        return get_post_meta($post_id, $name, true);
    };
    $hero_id = (int) $field('hero_image');
    $flag_id = (int) $field('svg_flag');
    $is_residency = $programme->post_type === 'residency';
    $visa_type = $is_residency ? trim((string) $field('visa_type')) : '';
    $facts = array(
        $is_residency
            ? array($field('Section_card_one_text_2'), $field('Section_card_one_text_1'))
            : array(__('Visa-free countries', 'pera-investment'), $field('visa_free_countries')),
        array(__('Minimum investment', 'pera-investment'), $field('minimum_requirement')),
        array(
            $is_residency ? __('Processing time', 'pera-investment') : __('Time to citizenship', 'pera-investment'),
            $field('processing_time')
        ),
    );
    $benefits_key = $is_residency ? 'in_brief' : 'In_brief';
    $eligibility_key = $is_residency ? 'who_can_get_it' : 'Who_can_get_it';
    $faq_rows = function_exists('pera_investment_parse_programme_faq')
        ? pera_investment_parse_programme_faq($field('seo_faq_v2'))
        : array();
    $sections = array(
        array('benefits', $field($benefits_key . '_heading') ?: __('Benefits', 'pera-investment'), '', $field($benefits_key . '_text')),
        array('eligibility', $field($eligibility_key . '_heading') ?: __('Eligibility', 'pera-investment'), '', $field($eligibility_key . '_text')),
        array('options', $field('options_heading') ?: __('Investment options', 'pera-investment'), $field('Options_text_summary'), $field('Options_text')),
        array('process', ($is_residency ? $field('onboarding_heading') : '') ?: __('How to apply', 'pera-investment'), $field('onboarding_text_summary'), $field('onboarding_process')),
        array('faq', __('Frequently asked questions', 'pera-investment'), $field('faq_text_summary'), $field('faq_text')),
    );
    $populated_facts = array_filter($facts, static function ($fact) {
        return trim((string) $fact[1]) !== '';
    });
    $summary_heading = $field('summary_heading');
    $summary_text = $field('summary_text');
    $has_overview = $summary_heading || $summary_text || $populated_facts;
    $sections = array_filter($sections, static function ($section) use ($faq_rows) {
        list($id, , $summary, $body) = $section;
        return ($id === 'faq' && $faq_rows) || trim((string) $summary) !== '' || trim((string) $body) !== '';
    });
    ?>
    <main>
        <section class="pi-hero">
            <?php if ($hero_id) : ?>
                <?php echo wp_get_attachment_image($hero_id, 'full', false, array('class' => 'pi-hero-image', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high')); ?>
            <?php endif; ?>
            <div class="pi-wrap pi-hero-content">
                <p class="pi-programme-kind">
                    <?php if ($flag_id) : ?>
                        <?php echo wp_get_attachment_image($flag_id, 'thumbnail', false, array('class' => 'pi-programme-flag', 'alt' => '')); ?>
                    <?php endif; ?>
                    <?php echo esc_html($is_residency ? __('Residency by investment', 'pera-investment') : __('Citizenship by investment', 'pera-investment')); ?>
                </p>
                <h1><?php echo esc_html(get_the_title($post_id)); ?></h1>
                <?php if ($visa_type !== '') : ?>
                    <p class="pi-visa-type"><?php echo esc_html($visa_type); ?></p>
                <?php endif; ?>
                <?php if (has_excerpt($post_id)) : ?>
                    <p class="pi-lead"><?php echo esc_html(get_the_excerpt($post_id)); ?></p>
                <?php endif; ?>
                <div class="pi-actions">
                    <a class="btn btn--solid btn--yellow" href="<?php echo esc_url(add_query_arg('programme', $post_id, pera_investment_nav_url('/contact-us/')) . '#enquiry-form'); ?>"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></a>
                    <?php if (isset($sections[2])) : ?>
                        <a class="btn btn--ghost btn--white" href="#options"><?php esc_html_e('See investment options', 'pera-investment'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <div class="pi-wrap pi-content pi-programme-content<?php echo $sections ? ' pi-programme-layout' : ''; ?>">
            <?php if ($sections) : ?>
                <nav class="content-panel-box pi-programme-nav" aria-label="<?php esc_attr_e('On this page', 'pera-investment'); ?>">
                    <ul>
                        <?php if ($has_overview) : ?>
                            <li><a href="#programme-summary"><?php esc_html_e('Overview', 'pera-investment'); ?></a></li>
                        <?php endif; ?>
                        <?php foreach ($sections as list($section_id, $heading)) : ?>
                            <li><a href="#<?php echo esc_attr($section_id); ?>"><?php echo esc_html($heading); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            <div class="pi-programme-sections">
                <?php if ($has_overview) : ?>
                    <section class="content-panel-box pi-overview" aria-labelledby="programme-summary">
                        <h2 id="programme-summary"><?php echo esc_html($summary_heading ?: __('Programme summary', 'pera-investment')); ?></h2>
                        <?php if ($populated_facts) : ?>
                            <dl class="pi-facts">
                                <?php foreach ($populated_facts as list($label, $value)) : ?>
                                    <div class="pi-fact feature-card">
                                        <dt><?php echo esc_html($label ?: __('Programme benefit', 'pera-investment')); ?></dt>
                                        <dd><?php echo esc_html($value); ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        <?php endif; ?>
                        <?php echo pera_investment_programme_markup($summary_text); ?>
                    </section>
                <?php endif; ?>
                <?php foreach ($sections as list($section_id, $heading, $summary, $body)) : ?>
                    <?php $show_structured_faq = $section_id === 'faq' && $faq_rows; ?>
                    <section id="<?php echo esc_attr($section_id); ?>" class="content-panel-box pi-card">
                        <header class="feature-card-header"><h2><?php echo esc_html($heading); ?></h2></header>
                        <?php echo pera_investment_programme_markup($summary); ?>
                        <?php if ($show_structured_faq) : ?>
                            <dl class="pi-programme-faq">
                                <?php foreach ($faq_rows as list($question, $answer)) : ?>
                                    <div>
                                        <dt><?php echo esc_html($question); ?></dt>
                                        <dd><?php echo esc_html($answer); ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        <?php else : ?>
                            <?php echo pera_investment_programme_markup($body); ?>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
<?php endif;
get_footer();
