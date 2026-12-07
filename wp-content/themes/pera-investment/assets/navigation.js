(() => {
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
