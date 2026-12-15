document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const input = document.getElementById(toggle.getAttribute('aria-controls'));

    if (!input) {
        return;
    }

    toggle.addEventListener('click', () => {
        const shouldShowPassword = input.type === 'password';
        const label = shouldShowPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
        const showIcon = toggle.querySelector('[data-password-icon="show"]');
        const hideIcon = toggle.querySelector('[data-password-icon="hide"]');

        input.type = shouldShowPassword ? 'text' : 'password';
        toggle.setAttribute('aria-label', label);
        toggle.setAttribute('title', label);
        toggle.setAttribute('aria-pressed', String(shouldShowPassword));
        showIcon?.classList.toggle('hidden', shouldShowPassword);
        hideIcon?.classList.toggle('hidden', !shouldShowPassword);
    });
});
