<footer class="pi-site-footer">
    <div class="pi-wrap pi-footer-inner">
        <div>
            <a class="pi-brand" href="<?php echo esc_url(pera_investment_nav_url('/')); ?>"><?php echo pera_investment_site_logo('white'); ?></a>
        </div>
        <nav aria-labelledby="footer-programmes">
            <h2 id="footer-programmes"><?php echo esc_html(pera_investment_nav_label(__('Programmes', 'pera-investment'), 'programmes')); ?></h2>
            <?php pera_investment_nav_list('footer-programmes', 'pi-footer-links', pera_investment_programme_links()); ?>
        </nav>
        <nav aria-labelledby="footer-company">
            <h2 id="footer-company"><?php echo esc_html(pera_investment_nav_label(__('Company', 'pera-investment'), 'company')); ?></h2>
            <?php pera_investment_nav_list('footer-company', 'pi-footer-links', pera_investment_company_links()); ?>
        </nav>
    </div>
    <div class="pi-footer-legal">
        <div class="pi-wrap pi-footer-legal-inner">
            <span>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></span>
            <a href="<?php echo esc_url(pera_investment_nav_url('/privacy-policy/')); ?>"><?php echo esc_html(pera_investment_nav_label(__('Privacy policy', 'pera-investment'), 'privacy')); ?></a>
            <a href="<?php echo esc_url(pera_investment_nav_url('/legal-disclaimer/')); ?>"><?php echo esc_html(pera_investment_nav_label(__('Legal disclaimer', 'pera-investment'), 'legal')); ?></a>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
