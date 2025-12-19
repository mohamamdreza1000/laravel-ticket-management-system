document.addEventListener(
    'DOMContentLoaded',
    function () {
        document.querySelectorAll('[data-target]').forEach(
            function (toggler) {
                const target = document.getElementById(toggler.dataset.target);
                
                if (target === null) {
                    return;
                }

                toggler.addEventListener(
                    'click',
                    function (e) {
                        e.preventDefault();

                        // document.querySelectorAll('.dropdown-menu').forEach(
                        //     function (element) {
                        //         if (element !== target) {
                        //             element.classList.remove('show');
                        //         }
                        //     }
                        // );

                        target.classList.toggle('is-active');
                        toggler.classList.toggle('is-active');
                    }
                );
            }
        );
    }
);
