(function () {
    'use strict';

    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    const leadForm = document.getElementById('leadForm');
    const thankYouModal = document.getElementById('thankYouModal');
    const modalClose = document.getElementById('modalClose');
    const modalOk = document.getElementById('modalOk');
    const modalBackdrop = document.getElementById('modalBackdrop');

    const fields = {
        nombre: {
            input: document.getElementById('nombre'),
            error: document.getElementById('error-nombre'),
            validate: function (value) {
                if (!value.trim()) return 'El nombre es obligatorio.';
                if (value.trim().length < 2) return 'Ingresa al menos 2 caracteres.';
                return '';
            }
        },
        email: {
            input: document.getElementById('email'),
            error: document.getElementById('error-email'),
            validate: function (value) {
                if (!value.trim()) return 'El correo electrónico es obligatorio.';
                const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!pattern.test(value.trim())) return 'Ingresa un correo electrónico válido.';
                return '';
            }
        },
        supermercado: {
            input: document.getElementById('supermercado'),
            error: document.getElementById('error-supermercado'),
            validate: function (value) {
                if (!value.trim()) return 'El nombre del supermercado es obligatorio.';
                if (value.trim().length < 3) return 'Ingresa al menos 3 caracteres.';
                return '';
            }
        }
    };

    function toggleNav() {
        const isOpen = navLinks.classList.toggle('is-open');
        navToggle.setAttribute('aria-expanded', String(isOpen));
    }

    function closeNav() {
        navLinks.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
    }

    function showFieldError(key, message) {
        const field = fields[key];
        field.error.textContent = message;
        field.input.classList.toggle('is-invalid', Boolean(message));
    }

    function validateField(key) {
        const field = fields[key];
        const message = field.validate(field.input.value);
        showFieldError(key, message);
        return !message;
    }

    function validateForm() {
        return Object.keys(fields).every(validateField);
    }

    function openModal() {
        thankYouModal.removeAttribute('hidden');
        document.body.style.overflow = 'hidden';
        modalOk.focus();
    }

    function closeModal() {
        thankYouModal.setAttribute('hidden', '');
        document.body.style.overflow = '';
    }

    function resetForm() {
        leadForm.reset();
        Object.keys(fields).forEach(function (key) {
            showFieldError(key, '');
        });
    }

    navToggle.addEventListener('click', toggleNav);

    navLinks.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeNav);
    });

    Object.keys(fields).forEach(function (key) {
        fields[key].input.addEventListener('blur', function () {
            validateField(key);
        });

        fields[key].input.addEventListener('input', function () {
            if (fields[key].error.textContent) {
                validateField(key);
            }
        });
    });

    leadForm.addEventListener('submit', function (event) {
        event.preventDefault();

        if (!validateForm()) {
            const firstInvalid = leadForm.querySelector('.is-invalid');
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        resetForm();
        openModal();
    });

    modalClose.addEventListener('click', closeModal);
    modalOk.addEventListener('click', closeModal);
    modalBackdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !thankYouModal.hasAttribute('hidden')) {
            closeModal();
        }
    });
})();
