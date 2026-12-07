<?php
$site_name = get_bloginfo('name');
$logo_id = (int) get_theme_mod('custom_logo');
$logo = $logo_id ? wp_get_attachment_image($logo_id, 'full', false, array('class' => 'pi-site-logo', 'alt' => $site_name)) : '';
$language_menu = function_exists('pera_ml_language_switcher') ? pera_ml_language_switcher(array('echo' => false)) : '';
$icon_url = get_stylesheet_directory_uri() . '/assets/icons.svg';
$menu_label = pera_investment_nav_label(__('Main menu', 'pera-investment'), 'main_menu');
$language_label = pera_investment_nav_label(__('Language', 'pera-investment'), 'language');
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header id="site-header" class="pi-header">
    <div class="pi-wrap pi-header-inner">
        <a class="pi-brand" href="<?php echo esc_url(pera_investment_nav_url('/')); ?>">
            <?php if ($logo) { echo $logo; } else { echo esc_html($site_name); } ?>
        </a>
        <div class="pi-header-actions">
            <?php if ($language_menu) : ?>
                <details class="pi-language-switcher">
                    <summary class="pi-header-control">
                        <svg aria-hidden="true" focusable="false"><use href="<?php echo esc_url($icon_url . '#icon-language'); ?>"></use></svg>
                        <span class="screen-reader-text"><?php echo esc_html($language_label); ?></span>
                    </summary>
                    <?php echo wp_kses_post($language_menu); ?>
                </details>
            <?php endif; ?>
            <button type="button" class="pi-header-control pi-menu-trigger" data-pi-open-menu hidden
                    aria-haspopup="dialog" aria-expanded="false" aria-controls="pi-offcanvas">
                <svg aria-hidden="true" focusable="false"><use href="<?php echo esc_url($icon_url . '#icon-bars'); ?>"></use></svg>
                <span class="screen-reader-text"><?php echo esc_html($menu_label); ?></span>
            </button>
        </div>
    </div>
</header>

<dialog id="pi-offcanvas" class="pi-offcanvas" aria-label="<?php echo esc_attr($menu_label); ?>">
    <div class="pi-offcanvas-inner">
        <div class="pi-offcanvas-top">
            <a class="pi-brand" href="<?php echo esc_url(pera_investment_nav_url('/')); ?>">
                <?php if ($logo) { echo $logo; } else { echo esc_html($site_name); } ?>
            </a>
            <form method="dialog">
                <button class="pi-header-control" type="submit" autofocus
                        aria-label="<?php echo esc_attr(pera_investment_nav_label(__('Close menu', 'pera-investment'), 'close')); ?>">&times;</button>
            </form>
        </div>
        <?php if ($language_menu) : ?>
            <div class="pi-offcanvas-language"><?php echo wp_kses_post($language_menu); ?></div>
        <?php endif; ?>
        <div class="pi-offcanvas-main">
            <nav aria-label="<?php echo esc_attr($menu_label); ?>">
                <?php
                pera_investment_nav_list('primary', 'pi-offcanvas-menu', array_merge(
                    array(array('/', pera_investment_nav_label(__('Home', 'pera-investment'), 'home'))),
                    pera_investment_programme_links(),
                    pera_investment_company_links()
                ));
                ?>
            </nav>
            <aside class="pi-offcanvas-contact">
                <h2><?php echo esc_html(pera_investment_nav_label(__('Talk to an expert', 'pera-investment'), 'talk_to_expert')); ?></h2>
                <a class="btn btn--ghost btn--white" href="<?php echo esc_url(pera_investment_nav_url('/contact-us/')); ?>">
                    <?php echo esc_html(pera_investment_nav_label(__('Contact us', 'pera-investment'), 'contact')); ?>
                </a>
            </aside>
        </div>
    </div>
</dialog>
