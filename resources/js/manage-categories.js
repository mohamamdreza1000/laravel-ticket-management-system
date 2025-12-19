function fetchAllTrRemoveButtons() {
    document.querySelectorAll('[data-tr-remove="true"]').forEach(
        function (deleteButton) {
            const parent = deleteButton.parentElement.parentElement;

            if (parent === null) {
                return;
            }

            deleteButton.addEventListener('click', () => parent.remove());
        }
    );
}

document.addEventListener(
    'DOMContentLoaded',
    function () {
        fetchAllTrRemoveButtons();
        document.querySelectorAll('[data-tr-add="true"]').forEach(
            function (addButton) {
                const tbody = addButton.parentElement.parentElement.querySelector('table').querySelector('tbody');

                if (tbody === null) {
                    return;
                }

                addButton.addEventListener
                (
                    'click',
                    function () {
                        const tr = document.createElement('tr');
                        const td = document.createElement('td');
                        const td2 = document.createElement('td');
                        const td3 = document.createElement('td');
                        const input = document.createElement('input');
                        const button = document.createElement('button');

                        td.textContent = 'X';

                        input.classList.add('input');
                        input.name = 'title_' + Math.floor(Date.now() / 1000);
                        input.required = true;
                        input.type = 'text';

                        button.classList.add('button', 'is-danger');
                        button.dataset.trRemove = true;
                        button.type = 'button';
                        button.textContent = '-';

                        td2.append(input);
                        td3.append(button);

                        tr.append(td, td2, td3);
                        tbody.append(tr);

                        fetchAllTrRemoveButtons();
                    }
                );
            }
        );
    }
);
