/* AATech Digital Safety and Literacy Platform - progressive enhancement. */
(function () {
    'use strict';

    // ---- Analyse form: character counter + submitting state ---------------
    var form = document.querySelector('[data-analyze-form]');
    if (form) {
        var textarea = form.querySelector('textarea');
        var counter = document.querySelector('[data-counter]');
        var submit = form.querySelector('button[type="submit"]');
        var label = submit ? submit.querySelector('[data-label]') : null;
        var busyText = submit ? submit.getAttribute('data-busy') : null;

        if (textarea && counter) {
            var max = parseInt(counter.getAttribute('data-max'), 10) || 6000;
            var update = function () {
                var len = textarea.value.length;
                counter.textContent = len + ' / ' + max;
                counter.classList.toggle('over', len > max);
            };
            textarea.addEventListener('input', update);
            update();
        }

        form.addEventListener('submit', function () {
            if (submit) {
                submit.disabled = true;
                submit.setAttribute('aria-busy', 'true');
                if (label && busyText) { label.textContent = busyText; }
            }
        });
    }

    // ---- Elements asking for confirmation before submitting ---------------
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('submit', function (event) {
            var message = el.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // ---- Copy-to-clipboard buttons ----------------------------------------
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var value = btn.getAttribute('data-copy');
            if (!value) { return; }
            navigator.clipboard.writeText(value).then(function () {
                var original = btn.textContent;
                btn.textContent = 'Copied';
                setTimeout(function () { btn.textContent = original; }, 1500);
            });
        });
    });
})();
