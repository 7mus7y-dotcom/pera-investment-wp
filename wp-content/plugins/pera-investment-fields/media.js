document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-pi-media], [data-pi-clear]');
    if (!button) return;

    const field = document.getElementById(button.dataset.piMedia || button.dataset.piClear);
    if (!field) return;

    if (button.dataset.piClear) {
        field.value = '';
        return;
    }

    const frame = wp.media({
        title: 'Choose a programme image',
        library: { type: 'image' },
        multiple: false,
    });
    frame.on('select', () => {
        field.value = frame.state().get('selection').first().id;
    });
    frame.open();
});
