document.addEventListener(
    'DOMContentLoaded',
    function () {
        // Find any form containing password and passwordConfirmation inputs
        const forms = document.querySelectorAll('form');

        forms.forEach(
            form => {
                const password = form.querySelector('[name="password"]');
                const passwordConfirmation = form.querySelector('[name="password_confirmation"]');

                if (password === null || passwordConfirmation === null) {
                    return;
                }

                form.addEventListener(
                    'submit',
                    function (e) {
                        if (password.value !== passwordConfirmation.value) {
                            e.preventDefault();// stop form submission
                            passwordConfirmation.focus();
                        }
                    }
                );
            }
        );
    }
);
