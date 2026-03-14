document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.querySelectorAll('select[name="status"]');

    if (statusSelect) {
        statusSelect.forEach(function (select) {
            const assignedToSelect = select.closest('form').querySelector('select[name="assignedTo"]');

            select.addEventListener('change', function () {
                if (this.value === 'assigned') {
                    assignedToSelect.classList.remove('hidden');
                } else {
                    assignedToSelect.classList.add('hidden');
                }
            });
        });
    }
});