<?php
$programme = get_queried_object();
get_header();

if ($programme instanceof WP_Post && in_array($programme->post_type, array('citizenship', 'residency'), true)) :
    $post_id = $programme->ID;
    $field = static function ($name) use ($post_id) {
        $source = get_post_meta($post_id, $name, true);
        return is_string($source) && function_exists('pera_ml_field')
            ? pera_ml_field($post_id, $name, $source)
            : $source;
    };
    $title = get_the_title($post_id);
    $enquiry_url = add_query_arg('programme', $post_id, pera_investment_nav_url('/contact-us/')) . '#enquiry-form';
    $programme_heading = static function ($heading) use ($title) {
        return str_replace('{post_title}', $title, (string) $heading);
    };
    $hero_id = (int) $field('hero_image');
    $flag_id = (int) $field('svg_flag');
    $is_residency = $programme->post_type === 'residency';
    $visa_type = $is_residency ? trim((string) $field('visa_type')) : '';
    $facts = array(
        array(__('Minimum investment', 'pera-investment'), $field('minimum_requirement')),
        array(
            $is_residency ? __('Processing time', 'pera-investment') : __('Time to citizenship', 'pera-investment'),
            $field('processing_time')
        ),
        $is_residency
            ? array($field('Section_card_one_text_2'), $field('Section_card_one_text_1'))
            : array(__('Visa-free countries', 'pera-investment'), $field('visa_free_countries')),
    );
    $benefits_key = $is_residency ? 'in_brief' : 'In_brief';
    $eligibility_key = $is_residency ? 'who_can_get_it' : 'Who_can_get_it';
    $faq_rows = function_exists('pera_investment_parse_programme_faq')
        ? pera_investment_parse_programme_faq($field('seo_faq_v2'))
        : array();
    $sections = array(
        array('options', $field('options_heading') ?: __('Investment options', 'pera-investment'), $field('Options_text_summary'), $field('Options_text')),
        array('eligibility', $field($eligibility_key . '_heading') ?: __('Eligibility', 'pera-investment'), '', $field($eligibility_key . '_text')),
        array('benefits', $field($benefits_key . '_heading') ?: __('Benefits', 'pera-investment'), '', $field($benefits_key . '_text')),
        array('process', ($is_residency ? $field('onboarding_heading') : '') ?: __('How to apply', 'pera-investment'), $field('onboarding_text_summary'), $field('onboarding_process')),
        array('faq', __('Frequently asked questions', 'pera-investment'), $field('faq_text_summary'), $field('faq_text')),
    );
    $populated_facts = array_filter($facts, static function ($fact) {
        return trim((string) $fact[1]) !== '';
    });
    $summary_heading = $field('summary_heading');
    $summary_text = $field('summary_text');
    $has_overview = $summary_heading || $summary_text;
    $sections = array_filter($sections, static function ($section) use ($faq_rows) {
        list($id, , $summary, $body) = $section;
        return ($id === 'faq' && $faq_rows) || trim((string) $summary) !== '' || trim((string) $body) !== '';
    });
    $jump_labels = array(
        'options' => __('Investment options', 'pera-investment'),
        'eligibility' => __('Eligibility', 'pera-investment'),
        'benefits' => __('Benefits', 'pera-investment'),
        'process' => __('How to apply', 'pera-investment'),
        'faq' => __('FAQs', 'pera-investment'),
    );
    $jump_links = $has_overview ? array('programme-summary' => __('Overview', 'pera-investment')) : array();
    foreach ($sections as list($section_id)) {
        $jump_links[$section_id] = $jump_labels[$section_id];
    }
    ?>
    <main class="pi-programme-page">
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
                <h1><?php echo esc_html($title); ?></h1>
                <?php if ($visa_type !== '') : ?>
                    <p class="pi-visa-type"><?php echo esc_html($visa_type); ?></p>
                <?php endif; ?>
                <?php if (has_excerpt($post_id)) : ?>
                    <p class="pi-lead"><?php echo esc_html(get_the_excerpt($post_id)); ?></p>
                <?php endif; ?>
                <div class="pi-actions">
                    <a class="btn btn--solid btn--yellow" href="<?php echo esc_url($enquiry_url); ?>"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></a>
                    <?php if (isset($sections[0])) : ?>
                        <a class="btn btn--ghost btn--white" href="#options"><?php esc_html_e('See investment options', 'pera-investment'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <?php if ($populated_facts) : ?>
            <div class="pi-wrap pi-programme-key-facts">
                <dl class="pi-facts">
                    <?php foreach ($populated_facts as list($label, $value)) : ?>
                        <div class="pi-fact feature-card">
                            <dt><?php echo esc_html($label ?: __('Programme benefit', 'pera-investment')); ?></dt>
                            <dd><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endif; ?>

        <div class="pi-wrap pi-content pi-programme-content<?php echo $sections ? ' pi-programme-layout' : ''; ?>">
            <?php if ($sections) : ?>
                <?php ob_start(); ?>
                <ul>
                    <?php foreach ($jump_links as $id => $label) : ?>
                        <li><a href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php $jump_list = ob_get_clean(); ?>
                <nav class="pi-programme-nav" aria-label="<?php esc_attr_e('On this page', 'pera-investment'); ?>">
                    <div class="pi-programme-nav-desktop"><?php echo $jump_list; ?></div>
                    <details class="pi-programme-nav-mobile">
                        <summary><?php esc_html_e('On this page', 'pera-investment'); ?></summary>
                        <?php echo $jump_list; ?>
                    </details>
                </nav>
            <?php endif; ?>
            <div class="pi-programme-sections">
                <?php if ($has_overview) : ?>
                    <section class="pi-overview" aria-labelledby="programme-summary">
                        <h2 id="programme-summary"><?php echo esc_html($programme_heading($summary_heading ?: __('Programme summary', 'pera-investment'))); ?></h2>
                        <?php echo pera_investment_programme_markup($summary_text); ?>
                    </section>
                <?php endif; ?>
                <?php foreach ($sections as list($section_id, $heading, $summary, $body)) : ?>
                    <?php $show_structured_faq = $section_id === 'faq' && $faq_rows; ?>
                    <section id="<?php echo esc_attr($section_id); ?>" class="pi-card">
                        <h2><?php echo esc_html($programme_heading($heading)); ?></h2>
                        <?php echo pera_investment_programme_markup($summary); ?>
                        <?php if ($show_structured_faq) : ?>
                            <div class="pi-programme-faq">
                                <?php foreach ($faq_rows as list($question, $answer)) : ?>
                                    <details>
                                        <summary><?php echo esc_html($question); ?></summary>
                                        <p><?php echo esc_html($answer); ?></p>
                                    </details>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <?php echo pera_investment_programme_markup($body); ?>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
                <section class="pi-programme-enquiry content-panel-box">
                    <h2><?php esc_html_e('Discuss your options', 'pera-investment'); ?></h2>
                    <a class="btn btn--solid btn--yellow" href="<?php echo esc_url($enquiry_url); ?>"><?php esc_html_e('Talk to an expert', 'pera-investment'); ?></a>
                </section>
            </div>
        </div>
    </main>
<?php endif;
get_footer();
