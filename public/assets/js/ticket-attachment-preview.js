(function () {
    'use strict';

    var input = document.getElementById('ticketAttachment');
    var wrap = document.getElementById('ticketAttachmentPreviewWrap');
    var preview = document.getElementById('ticketAttachmentPreview');
    var previewLink = document.getElementById('ticketAttachmentPreviewLink');
    var nameEl = document.getElementById('ticketAttachmentName');
    var metaEl = document.getElementById('ticketAttachmentMeta');
    var errorEl = document.getElementById('ticketAttachmentError');
    var removeBtn = document.getElementById('ticketAttachmentRemove');
    var form = document.getElementById('createTicketForm');

    if (!input || !wrap || !preview || !previewLink || !nameEl || !metaEl || !errorEl) {
        return;
    }

    // Mirror the server-side rules in StoreTicketRequest (mimes:jpg,jpeg,png, max:2048).
    var ALLOWED_TYPES = ['image/jpeg', 'image/png'];
    var MAX_BYTES = 2 * 1024 * 1024;
    var objectUrl = null;

    function formatSize(bytes) {
        if (bytes < 1024) {
            return bytes + ' B';
        }

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1).replace(/\.0$/, '') + ' KB';
        }

        return (bytes / (1024 * 1024)).toFixed(2).replace(/0$/, '').replace(/\.$/, '') + ' MB';
    }

    function revokeObjectUrl() {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
    }

    function hidePreview() {
        revokeObjectUrl();
        wrap.classList.add('hidden');
        preview.removeAttribute('src');
        previewLink.removeAttribute('href');
        nameEl.textContent = '';
        metaEl.textContent = '';
    }

    function showError(message) {
        hidePreview();
        errorEl.textContent = message;
        errorEl.classList.remove('hidden');
    }

    function hideError() {
        errorEl.textContent = '';
        errorEl.classList.add('hidden');
    }

    function clearAttachment(clearInput) {
        if (clearInput) {
            input.value = '';
        }

        hideError();
        hidePreview();
    }

    input.addEventListener('change', function () {
        var file = input.files && input.files[0];

        if (!file) {
            clearAttachment(false);
            return;
        }

        if (ALLOWED_TYPES.indexOf(file.type) === -1) {
            input.value = '';
            showError('Hanya file JPG atau PNG yang dapat digunakan sebagai foto bukti.');
            return;
        }

        if (file.size > MAX_BYTES) {
            input.value = '';
            showError('Ukuran foto melebihi 2 MB. Pilih foto yang lebih kecil.');
            return;
        }

        hideError();
        revokeObjectUrl();
        objectUrl = URL.createObjectURL(file);
        preview.src = objectUrl;
        previewLink.href = objectUrl;
        nameEl.textContent = file.name;
        metaEl.textContent = formatSize(file.size) + (file.type ? ' · ' + file.type.replace('image/', '').toUpperCase() : '');
        wrap.classList.remove('hidden');
    });

    removeBtn?.addEventListener('click', function () {
        clearAttachment(true);
        input.focus();
    });

    form?.addEventListener('reset', function () {
        window.setTimeout(function () {
            clearAttachment(false);
        }, 0);
    });
})();
