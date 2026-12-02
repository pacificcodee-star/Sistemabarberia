/* Validación visible sólo después de que la persona terminó de interactuar con el campo. */
(() => {
    'use strict';

    const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports('selector(:user-invalid)');
    const forms = document.querySelectorAll('form[data-validate]');

    const apply = (field, show) => {
        const invalid = show && !field.validity.valid;
        field.classList.toggle('user-invalid-fallback', !supportsUserInvalid && invalid);
        field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
    };

    forms.forEach((form) => {
        const fields = Array.from(form.querySelectorAll('input, select, textarea'))
            .filter((field) => !field.disabled && field.willValidate);

        fields.forEach((field) => {
            field.dataset.touched = '0';
            field.addEventListener('blur', () => {
                field.dataset.touched = '1';
                apply(field, true);
            });
            field.addEventListener('input', () => {
                if (field.dataset.touched === '1') {
                    apply(field, true);
                }
            });
        });

        form.addEventListener('submit', (event) => {
            let firstInvalid = null;
            fields.forEach((field) => {
                field.dataset.touched = '1';
                apply(field, true);
                if (!field.validity.valid && firstInvalid === null) {
                    firstInvalid = field;
                }
            });
            if (firstInvalid !== null) {
                event.preventDefault();
                firstInvalid.focus();
            }
        });
    });
})();
