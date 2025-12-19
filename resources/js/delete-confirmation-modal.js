document.addEventListener(
    'DOMContentLoaded',
    function () {
        document.querySelectorAll('[data-confirm="true"]').forEach(
            function (confirmButton) {
                const modal = confirmButton.parentElement.nextElementSibling;
                const modalBackground = modal.querySelector('.modal-background');

                if (modal === null) {
                    return;
                }

                const closeButton = modal.querySelector('[data-dismiss="true"]');
                const submitButton = modal.querySelector('[data-submit="true"]');

                if (closeButton === null || submitButton === null) {
                    return;
                }

                // Intercept form submit
                confirmButton.addEventListener(
                    'click',
                    function (e) {
                        e.preventDefault();
                        modal.classList.add('is-active');
                    }
                );

                // Close modal
                function closeModal() {
                    modal.classList.remove('is-active');
                }

                closeButton.addEventListener('click', closeModal);
                modalBackground.addEventListener('click', closeModal);

                // Confirm deletion
                submitButton.addEventListener(
                    'click',
                    function () {
                        closeModal();
                        confirmButton.closest('form').submit();
                    }
                );
            }
        );
    }
);
