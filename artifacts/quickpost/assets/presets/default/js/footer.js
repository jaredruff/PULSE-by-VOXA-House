(function () {
    'use strict';

    function initFooterAccordion() {
        var buttons = document.querySelectorAll('.footer__v2__acc-btn');
        if (!buttons.length) return;

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var col = btn.closest('.footer__v2__col');
                var isOpen = col.classList.contains('footer__v2__col--open');

                buttons.forEach(function (b) {
                    b.closest('.footer__v2__col').classList.remove('footer__v2__col--open');
                    b.setAttribute('aria-expanded', 'false');
                });

                if (!isOpen) {
                    col.classList.add('footer__v2__col--open');
                    btn.setAttribute('aria-expanded', 'true');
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
