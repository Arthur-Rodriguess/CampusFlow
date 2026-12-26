document.querySelectorAll('.form-password-toggle').forEach((toggle) => {
    const input = toggle.closest('.form-password-container')
                        .querySelector('.form-password-input');

    toggle.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.src = show ? toggle.dataset.closed : toggle.dataset.open;
        toggle.alt = show ? 'Ocultar senha' : 'Mostrar senha';
    });
});