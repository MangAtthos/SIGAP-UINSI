(function () {
    'use strict';

    const DEFAULT_DURATION = 1000;
    const QUEUE_GAP = 100;

    const ICONS = {
        pending: '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        success: '<path d="m5 13 4 4L19 7"/>',
        error: '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
        info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/>',
    };

    const queue = [];
    let layer = null;
    let card = null;
    let iconEl = null;
    let titleEl = null;
    let messageEl = null;
    let progressEl = null;
    let current = null;
    let advanceTimer = null;
    let revealTimer = null;

    function svg(type) {
        return '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
            + 'stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            + (ICONS[type] || ICONS.success) + '</svg>';
    }

    function buildLayer() {
        if (layer) {
            return;
        }

        layer = document.createElement('div');
        layer.className = 'notify-layer';
        layer.setAttribute('aria-hidden', 'true');
        layer.innerHTML = '<div class="notify-backdrop" data-notify-dismiss></div>'
            + '<div class="notify-card" role="alertdialog" aria-live="assertive" aria-atomic="true" data-type="success">'
            + '<span class="notify-spinner">'
            + '<span class="notify-ring"></span>'
            + '<span class="notify-icon"></span>'
            + '</span>'
            + '<p class="notify-title"></p>'
            + '<p class="notify-message"></p>'
            + '<span class="notify-track"><span class="notify-progress"></span></span>'
            + '</div>';

        document.body.appendChild(layer);

        card = layer.querySelector('.notify-card');
        iconEl = layer.querySelector('.notify-icon');
        titleEl = layer.querySelector('.notify-title');
        messageEl = layer.querySelector('.notify-message');
        progressEl = layer.querySelector('.notify-progress');

        layer.addEventListener('click', function (event) {
            if (event.target.closest('[data-notify-dismiss]')) {
                skip();
            }
        });
    }

    function hideLayer() {
        current = null;

        if (layer) {
            layer.classList.remove('is-open');
            layer.setAttribute('aria-hidden', 'true');
        }
    }

    function advance() {
        window.clearTimeout(advanceTimer);
        window.clearTimeout(revealTimer);
        advanceTimer = null;
        revealTimer = null;

        current = queue.shift() || null;

        if (!current) {
            hideLayer();
            return;
        }

        buildLayer();

        card.dataset.type = current.type;
        card.classList.remove('is-done');
        iconEl.classList.remove('is-done');
        titleEl.textContent = current.title;
        messageEl.textContent = current.message;
        iconEl.innerHTML = svg('pending');

        progressEl.style.animation = 'none';
        void progressEl.offsetWidth;
        progressEl.style.animation = '';
        progressEl.style.setProperty('--notify-duration', current.duration + 'ms');

        layer.classList.add('is-open');
        layer.setAttribute('aria-hidden', 'false');

        revealTimer = window.setTimeout(function () {
            if (!current) {
                return;
            }

            iconEl.innerHTML = svg(current.type);
            iconEl.classList.add('is-done');
            card.classList.add('is-done');
        }, Math.max(current.duration - 220, 120));

        advanceTimer = window.setTimeout(advance, current.duration + QUEUE_GAP);
    }

    function skip() {
        window.clearTimeout(advanceTimer);
        window.clearTimeout(revealTimer);
        advanceTimer = null;
        revealTimer = null;

        if (queue.length > 0) {
            advance();
        } else {
            hideLayer();
        }
    }

    function normalize(notice) {
        const type = notice.type === 'error' ? 'error' : (notice.type === 'info' ? 'info' : 'success');
        const duration = Number(notice.duration) > 0 ? Number(notice.duration) : DEFAULT_DURATION;

        return {
            type: type,
            title: notice.title || (type === 'error' ? 'Gagal' : 'Berhasil'),
            message: String(notice.message || ''),
            duration: Math.min(Math.max(duration, 1000), 5000),
        };
    }

    function show(notice) {
        if (!notice || !notice.message) {
            return;
        }

        queue.push(normalize(notice));

        if (!current) {
            advance();
        }
    }

    function boot() {
        (window.__sigapNotices || []).forEach(show);
        window.__sigapNotices = [];
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && current) {
            skip();
        }
    });

    window.SigapNotify = {
        show: show,
        success: function (message, title) {
            show({ type: 'success', title: title, message: message });
        },
        error: function (message, title) {
            show({ type: 'error', title: title, message: message });
        },
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
