document.addEventListener(
    'DOMContentLoaded',
    function () {
        document.querySelectorAll('form').forEach(
            function (form) {
                form.addEventListener(
                    'submit',
                    function (e) {
                        const fields = form.querySelectorAll('input, textarea');

                        function prevent(e, field) {
                            e.preventDefault();
                            field.focus();
                        }

                        for (const field of fields) {
                            // Normalize: remove \r\n and trim spaces
                            let cleaned = field.value.trim();
                            // trim Persian mini-spaces on right and left
                            cleaned = cleaned.replace(/^([\u200C\u200D\u00A0\u200F]+)/, '');
                            cleaned = cleaned.replace(/([\u200C\u200D\u00A0\u200F]+)$/, '');

                            // ----- REQUIRED CHECK -----
                            if (field.hasAttribute('required') === true && cleaned.length === 0) {
                                prevent(e, field);

                                return;
                            }

                            // ----- MINLENGTH CHECK -----
                            if (field.hasAttribute('minlength') === true) {
                                const minLen = parseInt(field.getAttribute('minlength'));

                                // Minlength should check cleaned value even if not required
                                if (cleaned.length > 0 && cleaned.length < minLen) {
                                    prevent(e, field);

                                    return;
                                }
                            }
                        }
                    }
                );
            }
        );
    }
);