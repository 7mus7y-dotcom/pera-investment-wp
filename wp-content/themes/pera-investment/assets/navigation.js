(() => {
    const header = document.getElementById('site-header');
    if (header) {
        const syncHeaderHeight = () => {
            const height = Math.round(header.getBoundingClientRect().height);
            document.documentElement.style.setProperty('--pi-header-height', height + 'px');
        };
        const hero = document.querySelector('main > :is(.pi-hero, .pi-archive-hero)');
        const setScrollState = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
            if (hero) {
                const headerBounds = header.getBoundingClientRect();
                const headerMiddle = headerBounds.top + headerBounds.height / 2;
                header.classList.toggle('is-over-hero', hero.getBoundingClientRect().bottom > headerMiddle);
            }
        };
        let frame = null;
        const requestScrollState = () => {
            if (frame !== null) return;
            frame = window.requestAnimationFrame(() => {
                setScrollState();
                frame = null;
            });
        };

        syncHeaderHeight();
        setScrollState();
        window.addEventListener('scroll', requestScrollState, {passive: true});
        window.addEventListener('pageshow', requestScrollState);
        if ('ResizeObserver' in window) {
            const observer = new window.ResizeObserver(() => {
                syncHeaderHeight();
                requestScrollState();
            });
            observer.observe(header);
            if (hero) observer.observe(hero);
        } else {
            window.addEventListener('resize', () => {
                syncHeaderHeight();
                requestScrollState();
            });
        }
    }

    const trigger = document.querySelector('[data-pi-open-menu]');
    const panel = document.getElementById('pi-offcanvas');
    if (!trigger || !panel || typeof panel.showModal !== 'function') return;

    trigger.hidden = false;
    trigger.addEventListener('click', () => {
        const language = document.querySelector('.pi-language-switcher[open]');
        if (language) language.open = false;

        panel.showModal();
        trigger.setAttribute('aria-expanded', 'true');
        document.body.classList.add('pi-menu-open');
    });
    panel.addEventListener('close', () => {
        trigger.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('pi-menu-open');
        trigger.focus();
    });
    panel.addEventListener('click', (event) => {
        if (event.target === panel) panel.close();
    });
})();
