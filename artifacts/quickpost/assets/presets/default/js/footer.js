(function () {
    'use strict';

    function initFooterAccordion() {
        var buttons = document.querySelectorAll('.footer__v2__acc-btn');
        if (!buttons.length) return;

        function toggleCol(btn) {
            var col = btn.closest('.footer__v2__col');
            var isOpen = col.classList.contains('footer__v2__col--open');

            // Close all
            buttons.forEach(function (b) {
                var c = b.closest('.footer__v2__col');
                c.classList.remove('footer__v2__col--open');
                b.setAttribute('aria-expanded', 'false');
            });

            // Open clicked if it was closed
            if (!isOpen) {
                col.classList.add('footer__v2__col--open');
                btn.setAttribute('aria-expanded', 'true');
            }
        }

        buttons.forEach(function (btn) {
            // Click
            btn.addEventListener('click', function () {
                toggleCol(btn);
            });

            // Keyboard: Enter / Space
            btn.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleCol(btn);
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFooterAccordion);
    } else {
        initFooterAccordion();
    }
}());
