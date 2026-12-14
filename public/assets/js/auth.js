(function () {
    'use strict';

    // Password reveal + native form submit feedback on the auth sheets.
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.togglePassword);
            if (!input) {
                return;
            }

            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', reveal ? 'true' : 'false');
            button.setAttribute('aria-label', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    document.querySelectorAll('.auth-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const button = form.querySelector('button[type="submit"]');
            const label = button ? button.querySelector('.auth-submit-label') : null;

            if (button) {
                button.disabled = true;
            }

            if (label) {
                label.dataset.originalLabel = label.textContent;
                label.textContent = 'Memproses…';
            }
        });
    });
})();
