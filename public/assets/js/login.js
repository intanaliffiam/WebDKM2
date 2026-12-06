document.addEventListener('DOMContentLoaded', function () {

    // ==============================
    // ELEMENT
    // ==============================

    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const loginButton = document.getElementById('loginButton');


    // ==============================
    // TOGGLE PASSWORD
    // ==============================

    if (togglePassword && passwordInput) {

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                String(isHidden)
            );

            togglePassword.innerHTML = isHidden
                ? `
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M3 3L21 21"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linecap="round"/>
                        <path d="M10.6 10.6A2 2 0 0 0 13.4 13.4"
                              stroke="currentColor"
                              stroke-width="1.7"/>
                        <path d="M9.9 5.3C10.6 5.1 11.3 5 12 5C18.5 5 22 12 22 12S20.7 14.6 18.5 16.4"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linecap="round"/>
                        <path d="M6.2 6.2C3.5 8.1 2 12 2 12S5.5 19 12 19C13.3 19 14.5 18.7 15.6 18.2"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linecap="round"/>
                    </svg>
                `
                : `
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                              stroke="currentColor"
                              stroke-width="1.7"/>
                        <circle cx="12" cy="12" r="3"
                                stroke="currentColor"
                                stroke-width="1.7"/>
                    </svg>
                `;

            passwordInput.focus();

        });

    }


    // ==============================
    // INPUT VALIDATION
    // ==============================

    function validateInput(input) {

        if (!input) return;

        const isValid = input.checkValidity();

        input.classList.toggle('is-invalid', !isValid);

        return isValid;
    }


    [emailInput, passwordInput].forEach(function (input) {

        if (!input) return;

        input.addEventListener('input', function () {
            validateInput(input);
        });

        input.addEventListener('blur', function () {
            if (input.value.trim() !== '') {
                validateInput(input);
            }
        });

    });


    // ==============================
    // LOGIN FORM SUBMISSION
    // ==============================

    if (loginForm) {

        loginForm.addEventListener('submit', function (event) {

            const emailValid = validateInput(emailInput);
            const passwordValid = validateInput(passwordInput);

            if (!emailValid || !passwordValid) {

                event.preventDefault();

                const invalidInput = loginForm.querySelector('.is-invalid');

                if (invalidInput) {
                    invalidInput.focus();
                }

                return;
            }

            // Tampilkan loading saat form dikirim
            if (loginButton) {

                loginButton.disabled = true;

                loginButton.classList.add('is-loading');

                const buttonText = loginButton.querySelector('.button-text');

                if (buttonText) {
                    buttonText.textContent = 'Memproses login...';
                }

            }

        });

    }


    // ==============================
    // AUTO DISMISS SUCCESS MESSAGE
    // ==============================

    const successAlert = document.querySelector('.alert-success');

    if (successAlert) {

        setTimeout(function () {

            successAlert.style.transition = 'opacity .4s ease, transform .4s ease';
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-8px)';

            setTimeout(function () {
                successAlert.remove();
            }, 450);

        }, 4500);

    }


    // ==============================
    // INITIAL FOCUS
    // ==============================

    if (emailInput && !emailInput.value) {
        emailInput.focus();
    }

});
