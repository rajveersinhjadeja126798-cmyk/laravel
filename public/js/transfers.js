(function () {
    'use strict';

    /**
     * Intercept delete form submissions to display a Bootstrap confirmation modal.
     */
    function initDeleteConfirmation() {
        const modalEl = document.getElementById('deleteConfirmModal');
        const messageEl = document.getElementById('deleteConfirmMessage');
        const confirmBtn = document.getElementById('confirmDeleteBtn');

        if (!modalEl || !messageEl || !confirmBtn || typeof bootstrap === 'undefined') {
            return;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        let pendingForm = null;

        document.addEventListener('submit', function (event) {
            const form = event.target.closest('.delete-transfer-form');
            if (!form) {
                return;
            }

            event.preventDefault();
            pendingForm = form;

            const label = form.getAttribute('data-record-label') || 'this stock transfer record';
            messageEl.textContent = 'Are you sure you want to delete transfer ' + label + '?';
            modal.show();
        });

        confirmBtn.addEventListener('click', function () {
            if (!pendingForm) {
                return;
            }
            const formToSubmit = pendingForm;
            pendingForm = null;
            modal.hide();
            formToSubmit.submit();
        });
    }

    /**
     * Provide instant inline feedback if source and destination locations match.
     */
    function initLocationCheck() {
        const sourceEl = document.getElementById('sourceLocation');
        const destinationEl = document.getElementById('destinationLocation');
        const destinationErrorEl = document.getElementById('destinationLocationError');

        if (!sourceEl || !destinationEl || !destinationErrorEl) {
            return;
        }

        function checkLocations() {
            const source = sourceEl.value.trim();
            const destination = destinationEl.value.trim();

            if (source && destination && source.toLowerCase() === destination.toLowerCase()) {
                destinationEl.classList.add('is-invalid');
                destinationErrorEl.textContent = 'Destination location must be different from the source location.';
            } else if (destinationErrorEl.textContent.includes('different from the source')) {
                destinationEl.classList.remove('is-invalid');
                destinationErrorEl.textContent = '';
            }
        }

        sourceEl.addEventListener('change', checkLocations);
        destinationEl.addEventListener('change', checkLocations);
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDeleteConfirmation();
        initLocationCheck();
    });
})();
