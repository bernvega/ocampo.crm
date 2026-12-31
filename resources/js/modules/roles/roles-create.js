document.addEventListener('DOMContentLoaded', () => {

    const groups = document.querySelectorAll('[data-permission-group]');

    groups.forEach(group => {

        const selectAll = group.querySelector('[data-select-all]');
        const permissions = group.querySelectorAll('[data-permission]');
        const details = group.closest('details');
        const counter = details.querySelector('[data-permission-counter]');

        const updateGroup = () => {

            const total = permissions.length;

            const selected = Array.from(permissions)
                .filter(permission => permission.checked)
                .length;

            counter.textContent = `${selected} / ${total}`;

            selectAll.checked = total > 0 && selected === total;

            selectAll.indeterminate =
                selected > 0 && selected < total;
        };


        selectAll.addEventListener('change', () => {
            permissions.forEach(permission => {
                permission.checked = selectAll.checked;
            });

            updateGroup();
        });


        permissions.forEach(permission => {

            permission.addEventListener('change', () => {
                updateGroup();
            });

        });

        updateGroup();

    });

});
