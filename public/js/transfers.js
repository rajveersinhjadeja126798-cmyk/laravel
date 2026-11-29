(function () {
    'use strict';

    const STORAGE_KEY = 'stock_transfers';
    const SEEDED_KEY = 'stock_transfers_seeded';
    const FLASH_KEY = 'stock_transfer_flash';
    const ALLOWED_STATUSES = ['Pending', 'In Transit', 'Completed', 'Cancelled'];

    const config = window.STOCK_TRANSFER_CONFIG || {
        indexUrl: '/transfers',
        createUrl: '/transfers/create',
        showUrlTemplate: '/transfers/__ID__',
        editUrlTemplate: '/transfers/__ID__/edit'
    };

    /**
     * Format a local date offset from today as YYYY-MM-DD.
     */
    function getLocalDateString(daysOffset) {
        const date = new Date();
        date.setDate(date.getDate() + (daysOffset || 0));
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return year + '-' + month + '-' + day;
    }

    /**
     * Build default sample records for initial demonstration.
     */
    function buildSampleTransfers() {
        const now = new Date().toISOString();
        return [
            {
                id: 1,
                product: 'HP LaserJet Toner Cartridge',
                source_location: 'Main Warehouse',
                destination_location: 'North Branch',
                quantity: 15,
                transfer_date: getLocalDateString(0),
                status: 'Pending',
                created_at: now,
                updated_at: now
            },
            {
                id: 2,
                product: 'Wireless Barcode Scanner',
                source_location: 'North Branch',
                destination_location: 'West Store',
                quantity: 8,
                transfer_date: getLocalDateString(0),
                status: 'In Transit',
                created_at: now,
                updated_at: now
            },
            {
                id: 3,
                product: 'USB-C Hub 6-in-1 Adapter',
                source_location: 'East Warehouse',
                destination_location: 'City Center Store',
                quantity: 30,
                transfer_date: getLocalDateString(-1),
                status: 'In Transit',
                created_at: now,
                updated_at: now
            },
            {
                id: 4,
                product: 'A4 Printing Paper (Box)',
                source_location: 'Main Warehouse',
                destination_location: 'South Branch',
                quantity: 50,
                transfer_date: getLocalDateString(-2),
                status: 'Completed',
                created_at: now,
                updated_at: now
            },
            {
                id: 5,
                product: 'POS Thermal Receipt Rolls',
                source_location: 'City Center Store',
                destination_location: 'Airport Outlet',
                quantity: 40,
                transfer_date: getLocalDateString(-3),
                status: 'Cancelled',
                created_at: now,
                updated_at: now
            }
        ];
    }

    /**
     * Seed sample data only on the very first visit when LocalStorage has no key yet.
     */
    function ensureInitialData() {
        const existing = localStorage.getItem(STORAGE_KEY);
        const alreadySeeded = localStorage.getItem(SEEDED_KEY) === '1';

        if (existing === null && !alreadySeeded) {
            saveAllTransfers(buildSampleTransfers());
            localStorage.setItem(SEEDED_KEY, '1');
        }
    }

    function getAllTransfers() {
        ensureInitialData();
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                return [];
            }
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (err) {
            return [];
        }
    }

    function saveAllTransfers(transfers) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(transfers));
        localStorage.setItem(SEEDED_KEY, '1');
    }

    function getTransferById(id) {
        const numericId = Number(id);
        return getAllTransfers().find(function (item) {
            return Number(item.id) === numericId;
        }) || null;
    }

    function getNextId(transfers) {
        if (!transfers.length) {
            return 1;
        }
        const maxId = transfers.reduce(function (max, item) {
            const currentId = Number(item.id) || 0;
            return currentId > max ? currentId : max;
        }, 0);
        return maxId + 1;
    }

    function buildUrl(template, id) {
        return template.replace('__ID__', encodeURIComponent(String(id)));
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function getStatusBadgeClass(status) {
        switch (status) {
            case 'Pending':
                return 'bg-warning text-dark';
            case 'In Transit':
                return 'bg-info text-dark';
            case 'Completed':
                return 'bg-success';
            case 'Cancelled':
                return 'bg-secondary';
            default:
                return 'bg-light text-dark border';
        }
    }

    function getStatusBadgeHtml(status) {
        return '<span class="badge ' + getStatusBadgeClass(status) + '">' + escapeHtml(status) + '</span>';
    }

    function formatDateDisplay(dateStr) {
        if (!dateStr) {
            return '-';
        }
        const parts = String(dateStr).split('-');
        if (parts.length !== 3) {
            return dateStr;
        }
        const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        if (Number.isNaN(date.getTime())) {
            return dateStr;
        }
        return date.toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: '2-digit'
        });
    }

    function formatDateTimeDisplay(isoStr) {
        if (!isoStr) {
            return '-';
        }
        const date = new Date(isoStr);
        if (Number.isNaN(date.getTime())) {
            return isoStr;
        }
        return date.toLocaleString();
    }

    function setFlash(message, type) {
        sessionStorage.setItem(FLASH_KEY, JSON.stringify({
            message: message,
            type: type || 'success'
        }));
    }

    function renderFlash(immediateFlash) {
        const container = document.getElementById('flashAlertContainer');
        if (!container) {
            return;
        }

        let flash = immediateFlash || null;
        if (!flash) {
            const raw = sessionStorage.getItem(FLASH_KEY);
            if (!raw) {
                return;
            }
            sessionStorage.removeItem(FLASH_KEY);
            try {
                flash = JSON.parse(raw);
            } catch (err) {
                return;
            }
        }

        if (!flash || !flash.message) {
            return;
        }

        const alertType = flash.type === 'danger' ? 'alert-danger' : 'alert-success';
        container.innerHTML =
            '<div class="alert ' + alertType + ' alert-dismissible fade show" role="alert">' +
                escapeHtml(flash.message) +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>';
    }

    /**
     * Reusable confirmation modal backed by Bootstrap 5.
     */
    function openConfirmModal(options) {
        const modalEl = document.getElementById('deleteConfirmModal');
        const titleEl = document.getElementById('deleteConfirmModalLabel');
        const messageEl = document.getElementById('deleteConfirmMessage');
        const confirmBtn = document.getElementById('confirmDeleteBtn');

        if (!modalEl || !confirmBtn) {
            return;
        }

        titleEl.textContent = options.title || 'Confirm Delete';
        messageEl.textContent = options.message || 'Are you sure you want to proceed?';
        confirmBtn.textContent = options.confirmText || 'Delete Record';
        confirmBtn.className = 'btn ' + (options.confirmBtnClass || 'btn-danger');

        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        const newBtn = confirmBtn.cloneNode(true);
        confirmBtn.parentNode.replaceChild(newBtn, confirmBtn);

        newBtn.addEventListener('click', function () {
            modal.hide();
            if (typeof options.onConfirm === 'function') {
                options.onConfirm();
            }
        });

        modal.show();
    }

    function deleteTransferById(id) {
        const numericId = Number(id);
        const transfers = getAllTransfers();
        const updated = transfers.filter(function (item) {
            return Number(item.id) !== numericId;
        });
        saveAllTransfers(updated);
    }

    /**
     * Index page: summary counts, filters, table rendering, and delete/reset actions.
     */
    function initIndexPage() {
        const page = document.getElementById('transfersIndexPage');
        if (!page) {
            return;
        }

        const filterDate = document.getElementById('filterDate');
        const filterStatus = document.getElementById('filterStatus');
        const filterSearch = document.getElementById('filterSearch');
        const resetFiltersBtn = document.getElementById('resetFiltersBtn');
        const resetSampleDataBtn = document.getElementById('resetSampleDataBtn');
        const tableBody = document.getElementById('transfersTableBody');
        const countLabel = document.getElementById('recordsCountLabel');

        function renderSummary(allTransfers) {
            const totalEl = document.getElementById('totalCount');
            const pendingEl = document.getElementById('pendingCount');
            const inTransitEl = document.getElementById('inTransitCount');
            const completedEl = document.getElementById('completedCount');

            totalEl.textContent = String(allTransfers.length);
            pendingEl.textContent = String(allTransfers.filter(function (t) { return t.status === 'Pending'; }).length);
            inTransitEl.textContent = String(allTransfers.filter(function (t) { return t.status === 'In Transit'; }).length);
            completedEl.textContent = String(allTransfers.filter(function (t) { return t.status === 'Completed'; }).length);
        }

        function renderTable() {
            const allTransfers = getAllTransfers();
            renderSummary(allTransfers);

            const selectedDate = filterDate.value.trim();
            const selectedStatus = filterStatus.value.trim();
            const searchTerm = filterSearch.value.trim().toLowerCase();

            const filtered = allTransfers
                .filter(function (record) {
                    if (selectedDate && record.transfer_date !== selectedDate) {
                        return false;
                    }
                    if (selectedStatus && record.status !== selectedStatus) {
                        return false;
                    }
                    if (searchTerm) {
                        const haystack = [
                            record.product,
                            record.source_location,
                            record.destination_location
                        ].join(' ').toLowerCase();
                        if (!haystack.includes(searchTerm)) {
                            return false;
                        }
                    }
                    return true;
                })
                .sort(function (a, b) {
                    if (b.transfer_date !== a.transfer_date) {
                        return String(b.transfer_date).localeCompare(String(a.transfer_date));
                    }
                    return Number(b.id) - Number(a.id);
                });

            countLabel.textContent = 'Showing ' + filtered.length + ' of ' + allTransfers.length + ' record(s)';

            if (!filtered.length) {
                const hasActiveFilter = Boolean(selectedDate || selectedStatus || searchTerm);
                const emptyText = hasActiveFilter
                    ? 'No stock transfer records match your selected filters.'
                    : 'No stock transfer records found in LocalStorage. Click "Add New Transfer" to create one.';

                tableBody.innerHTML =
                    '<tr>' +
                        '<td colspan="8" class="text-center text-muted py-4">' + escapeHtml(emptyText) + '</td>' +
                    '</tr>';
                return;
            }

            const rowsHtml = filtered.map(function (record) {
                const showUrl = buildUrl(config.showUrlTemplate, record.id);
                const editUrl = buildUrl(config.editUrlTemplate, record.id);

                return (
                    '<tr>' +
                        '<td>#' + escapeHtml(record.id) + '</td>' +
                        '<td class="fw-semibold">' + escapeHtml(record.product) + '</td>' +
                        '<td>' + escapeHtml(record.source_location) + '</td>' +
                        '<td>' + escapeHtml(record.destination_location) + '</td>' +
                        '<td>' + escapeHtml(record.quantity) + '</td>' +
                        '<td>' + escapeHtml(formatDateDisplay(record.transfer_date)) + '</td>' +
                        '<td>' + getStatusBadgeHtml(record.status) + '</td>' +
                        '<td class="text-center text-nowrap">' +
                            '<a href="' + escapeHtml(showUrl) + '" class="btn btn-sm btn-outline-primary me-1">View</a>' +
                            '<a href="' + escapeHtml(editUrl) + '" class="btn btn-sm btn-outline-warning me-1">Edit</a>' +
                            '<button type="button" class="btn btn-sm btn-outline-danger delete-row-btn" data-id="' + escapeHtml(record.id) + '" data-product="' + escapeHtml(record.product) + '">Delete</button>' +
                        '</td>' +
                    '</tr>'
                );
            }).join('');

            tableBody.innerHTML = rowsHtml;
        }

        filterDate.addEventListener('change', renderTable);
        filterStatus.addEventListener('change', renderTable);
        filterSearch.addEventListener('input', renderTable);

        resetFiltersBtn.addEventListener('click', function () {
            filterDate.value = '';
            filterStatus.value = '';
            filterSearch.value = '';
            renderTable();
        });

        resetSampleDataBtn.addEventListener('click', function () {
            openConfirmModal({
                title: 'Reset Sample Data',
                message: 'Replace all current LocalStorage records with the default sample stock transfers?',
                confirmText: 'Reset Sample Data',
                confirmBtnClass: 'btn-primary',
                onConfirm: function () {
                    saveAllTransfers(buildSampleTransfers());
                    filterDate.value = '';
                    filterStatus.value = '';
                    filterSearch.value = '';
                    renderTable();
                    renderFlash({
                        message: 'Sample stock transfer data has been restored.',
                        type: 'success'
                    });
                }
            });
        });

        tableBody.addEventListener('click', function (event) {
            const btn = event.target.closest('.delete-row-btn');
            if (!btn) {
                return;
            }
            const id = btn.getAttribute('data-id');
            const product = btn.getAttribute('data-product') || ('#' + id);

            openConfirmModal({
                title: 'Confirm Delete',
                message: 'Are you sure you want to delete transfer #' + id + ' (' + product + ')?',
                confirmText: 'Delete Record',
                confirmBtnClass: 'btn-danger',
                onConfirm: function () {
                    deleteTransferById(id);
                    renderTable();
                    renderFlash({
                        message: 'Stock transfer #' + id + ' was deleted.',
                        type: 'success'
                    });
                }
            });
        });

        renderTable();
    }

    /**
     * Validate create/edit form inputs.
     */
    function validateFormInputs(elements) {
        const errors = {};

        const product = elements.product.value.trim();
        const source = elements.source.value.trim();
        const destination = elements.destination.value.trim();
        const quantityRaw = elements.quantity.value.trim();
        const transferDate = elements.transferDate.value.trim();
        const status = elements.status.value.trim();

        if (!product) {
            errors.product = 'Product name is required.';
        } else if (product.length > 120) {
            errors.product = 'Product name cannot exceed 120 characters.';
        }

        if (!source) {
            errors.source = 'Please select a source location.';
        }

        if (!destination) {
            errors.destination = 'Please select a destination location.';
        } else if (source && destination.toLowerCase() === source.toLowerCase()) {
            errors.destination = 'Destination location must be different from the source location.';
        }

        if (elements.quantity.validity && elements.quantity.validity.badInput) {
            errors.quantity = 'Quantity must be a positive whole number greater than 0.';
        } else if (!quantityRaw) {
            errors.quantity = 'Quantity is required.';
        } else if (!/^\d+$/.test(quantityRaw) || Number(quantityRaw) <= 0) {
            errors.quantity = 'Quantity must be a positive whole number greater than 0.';
        }

        if (!transferDate) {
            errors.transferDate = 'Transfer date is required.';
        } else if (!/^\d{4}-\d{2}-\d{2}$/.test(transferDate)) {
            errors.transferDate = 'Please enter a valid transfer date.';
        }

        if (!status || !ALLOWED_STATUSES.includes(status)) {
            errors.status = 'Please select a valid transfer status.';
        }

        return {
            isValid: Object.keys(errors).length === 0,
            errors: errors,
            cleaned: {
                product: product,
                source_location: source,
                destination_location: destination,
                quantity: Number(quantityRaw),
                transfer_date: transferDate,
                status: status
            }
        };
    }

    function applyFieldError(inputEl, errorEl, message) {
        if (!inputEl || !errorEl) {
            return;
        }
        if (message) {
            inputEl.classList.add('is-invalid');
            errorEl.textContent = message;
        } else {
            inputEl.classList.remove('is-invalid');
            errorEl.textContent = '';
        }
    }

    /**
     * Create and Edit form initialization & submission.
     */
    function initFormPage() {
        const form = document.getElementById('transferForm');
        if (!form) {
            return;
        }

        const mode = form.getAttribute('data-mode');
        const transferId = form.getAttribute('data-transfer-id');
        const summaryError = document.getElementById('formSummaryError');

        const elements = {
            product: document.getElementById('product'),
            source: document.getElementById('sourceLocation'),
            destination: document.getElementById('destinationLocation'),
            quantity: document.getElementById('quantity'),
            transferDate: document.getElementById('transferDate'),
            status: document.getElementById('status')
        };

        const errorElements = {
            product: document.getElementById('productError'),
            source: document.getElementById('sourceLocationError'),
            destination: document.getElementById('destinationLocationError'),
            quantity: document.getElementById('quantityError'),
            transferDate: document.getElementById('transferDateError'),
            status: document.getElementById('statusError')
        };

        if (mode === 'create') {
            if (!elements.transferDate.value) {
                elements.transferDate.value = getLocalDateString(0);
            }
            if (!elements.status.value) {
                elements.status.value = 'Pending';
            }
        } else if (mode === 'edit') {
            const existing = getTransferById(transferId);
            if (!existing) {
                const editCard = document.getElementById('editFormCard');
                const notFound = document.getElementById('notFoundState');
                if (editCard) {
                    editCard.classList.add('d-none');
                }
                if (notFound) {
                    notFound.classList.remove('d-none');
                }
                return;
            }

            elements.product.value = existing.product || '';
            elements.source.value = existing.source_location || '';
            elements.destination.value = existing.destination_location || '';
            elements.quantity.value = existing.quantity != null ? String(existing.quantity) : '';
            elements.transferDate.value = existing.transfer_date || '';
            elements.status.value = existing.status || '';
        }

        function checkLocationsLive() {
            const src = elements.source.value.trim();
            const dst = elements.destination.value.trim();
            if (src && dst && src.toLowerCase() === dst.toLowerCase()) {
                applyFieldError(
                    elements.destination,
                    errorElements.destination,
                    'Destination location must be different from the source location.'
                );
            } else if (errorElements.destination.textContent.includes('different from the source')) {
                applyFieldError(elements.destination, errorElements.destination, '');
            }
        }

        Object.keys(elements).forEach(function (key) {
            const eventName = elements[key].tagName === 'SELECT' ? 'change' : 'input';
            elements[key].addEventListener(eventName, function () {
                applyFieldError(elements[key], errorElements[key], '');
                if (key === 'source' || key === 'destination') {
                    checkLocationsLive();
                }
                if (summaryError) {
                    summaryError.classList.add('d-none');
                    summaryError.textContent = '';
                }
            });
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const result = validateFormInputs(elements);

            Object.keys(elements).forEach(function (key) {
                applyFieldError(elements[key], errorElements[key], result.errors[key] || '');
            });

            if (!result.isValid) {
                if (summaryError) {
                    summaryError.textContent = 'Please fix the highlighted fields below before saving.';
                    summaryError.classList.remove('d-none');
                }
                const firstInvalidKey = Object.keys(elements).find(function (key) {
                    return Boolean(result.errors[key]);
                });
                if (firstInvalidKey) {
                    elements[firstInvalidKey].focus();
                }
                return;
            }

            const transfers = getAllTransfers();
            const now = new Date().toISOString();

            if (mode === 'create') {
                const newRecord = {
                    id: getNextId(transfers),
                    product: result.cleaned.product,
                    source_location: result.cleaned.source_location,
                    destination_location: result.cleaned.destination_location,
                    quantity: result.cleaned.quantity,
                    transfer_date: result.cleaned.transfer_date,
                    status: result.cleaned.status,
                    created_at: now,
                    updated_at: now
                };
                transfers.push(newRecord);
                saveAllTransfers(transfers);
                setFlash('Stock transfer #' + newRecord.id + ' created successfully.', 'success');
                window.location.href = config.indexUrl;
            } else if (mode === 'edit') {
                const numericId = Number(transferId);
                const index = transfers.findIndex(function (item) {
                    return Number(item.id) === numericId;
                });

                if (index === -1) {
                    setFlash('Could not update record #' + transferId + ' because it no longer exists.', 'danger');
                    window.location.href = config.indexUrl;
                    return;
                }

                transfers[index] = {
                    id: transfers[index].id,
                    product: result.cleaned.product,
                    source_location: result.cleaned.source_location,
                    destination_location: result.cleaned.destination_location,
                    quantity: result.cleaned.quantity,
                    transfer_date: result.cleaned.transfer_date,
                    status: result.cleaned.status,
                    created_at: transfers[index].created_at || now,
                    updated_at: now
                };
                saveAllTransfers(transfers);
                setFlash('Stock transfer #' + numericId + ' updated successfully.', 'success');
                window.location.href = config.indexUrl;
            }
        });
    }

    /**
     * Detail view page initialization.
     */
    function initDetailPage() {
        const page = document.getElementById('transferDetailPage');
        if (!page) {
            return;
        }

        const transferId = page.getAttribute('data-transfer-id');
        const record = getTransferById(transferId);

        const detailCard = document.getElementById('detailCard');
        const notFound = document.getElementById('notFoundState');

        if (!record) {
            if (notFound) {
                notFound.classList.remove('d-none');
            }
            return;
        }

        document.getElementById('detailId').textContent = '#' + record.id;
        document.getElementById('detailProduct').textContent = record.product;
        document.getElementById('detailSource').textContent = record.source_location;
        document.getElementById('detailDestination').textContent = record.destination_location;
        document.getElementById('detailQuantity').textContent = String(record.quantity) + ' unit(s)';
        document.getElementById('detailDate').textContent =
            formatDateDisplay(record.transfer_date) + ' (' + record.transfer_date + ')';
        document.getElementById('detailStatus').innerHTML = getStatusBadgeHtml(record.status);
        document.getElementById('detailStatusBadge').innerHTML = getStatusBadgeHtml(record.status);
        document.getElementById('detailUpdatedAt').textContent = formatDateTimeDisplay(record.updated_at);

        detailCard.classList.remove('d-none');

        const deleteBtn = document.getElementById('detailDeleteBtn');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function () {
                openConfirmModal({
                    title: 'Confirm Delete',
                    message: 'Are you sure you want to delete transfer #' + record.id + ' (' + record.product + ')?',
                    confirmText: 'Delete Record',
                    confirmBtnClass: 'btn-danger',
                    onConfirm: function () {
                        deleteTransferById(record.id);
                        setFlash('Stock transfer #' + record.id + ' was deleted.', 'success');
                        window.location.href = config.indexUrl;
                    }
                });
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderFlash();
        initIndexPage();
        initFormPage();
        initDetailPage();
    });
})();
