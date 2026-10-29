document.querySelectorAll('[data-password-target]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordTarget);
        const isVisible = input.type === 'password';

        input.type = isVisible ? 'text' : 'password';
        button.textContent = isVisible ? 'Sembunyikan' : 'Tampilkan';
        button.setAttribute('aria-pressed', String(isVisible));
    });
});
