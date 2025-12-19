document.addEventListener(
    'DOMContentLoaded',
    function () {
        document.querySelectorAll('[data-autoresize="true"]').forEach(
            function (textarea) {
                textarea.rows = 1;

                function resizeTextarea() {
                    textarea.style.height = 'auto';// reset height
                    textarea.style.height = textarea.scrollHeight + 'px';// expand to fit content
                }

                resizeTextarea();
                textarea.addEventListener('input', resizeTextarea);
            }
        );
    }
);
