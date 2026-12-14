(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const overlay = document.getElementById('modalOverlay');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');

    let modalDirty = false;
    let modalKind = 'detail';
    let currentUrl = null;

    const ICONS = {
        checkCircle: '<circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
        alert: '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/>',
        refresh: '<path d="M21 12a9 9 0 0 1-15 6.7L3 16"/><path d="M3 21v-5h5"/><path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5"/>',
    };

    function icon(name, size) {
        return '<svg width="' + (size || 16) + '" height="' + (size || 16) + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ICONS[name] || '') + '</svg>';
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function toast(message, type, title, duration) {
        if (!message || !window.SigapNotify) {
            return;
        }

        window.SigapNotify.show({
            type: type === 'error' ? 'error' : 'success',
            title: title || (type === 'error' ? 'Gagal' : 'Berhasil'),
            message: message,
            duration: duration,
        });
    }

    function openModal(url, kind) {
        modalKind = kind || 'detail';
        currentUrl = url;
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
        modalTitle.textContent = 'Detail';
        modalBody.innerHTML = '<div class="space-y-3"><div class="surface-flat p-4"><div class="skeleton mb-3 h-4 w-1/3"></div><div class="skeleton mb-2 h-3 w-2/3"></div><div class="skeleton h-3 w-1/2"></div></div></div>';
        loadModal(url);
    }

    async function loadModal(url) {
        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const payload = await response.json();

            if (!response.ok) {
                throw new Error(payload.message || 'Gagal memuat data.');
            }

            modalTitle.textContent = payload.title || 'Detail';
            modalBody.innerHTML = payload.html || '';
        } catch (error) {
            modalBody.innerHTML = '<div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-700">' + escapeHtml(error.message) + '</div>';
        }
    }

    function closeModal() {
        overlay.classList.remove('open');
        document.body.style.overflow = '';

        if (modalDirty) {
            modalDirty = false;
            window.location.reload();
        }
    }

    function showAlert(containerId, message, errors) {
        const box = document.getElementById(containerId);

        if (!box) {
            return;
        }

        let html = '<div class="mb-3 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-700"><p class="font-semibold">' + escapeHtml(message) + '</p>';

        if (errors && Object.keys(errors).length > 0) {
            html += '<ul class="mt-1 list-disc pl-5 text-xs">';
            Object.keys(errors).forEach(function (key) {
                errors[key].forEach(function (msg) {
                    html += '<li>' + escapeHtml(msg) + '</li>';
                });
            });
            html += '</ul>';
        }

        html += '</div>';
        box.innerHTML = html;
    }

    function refreshTicketDetail() {
        const openId = new URLSearchParams(window.location.search).get('open');
        const reloadUrl = currentUrl || (openId ? '/app/tiket/' + openId : null);

        if (reloadUrl) {
            loadModal(reloadUrl);
        }
    }

    function showConflict(payload) {
        const box = document.getElementById('detailAlert');

        if (!box) {
            return;
        }

        const currentVersion = payload.data && payload.data.current_version !== undefined
            ? ' Versi terbaru: ' + payload.data.current_version + '.'
            : '';

        box.innerHTML = '<div class="mb-4 rounded-xl border border-rose-500/50 bg-rose-500/10 p-4 text-sm text-rose-800">'
            + '<p class="flex items-center gap-2 font-bold">' + icon('alert', 16) + '409 Conflict — Tiket sudah diubah pengguna lain</p>'
            + '<p class="mt-1 text-rose-700">' + escapeHtml(payload.message) + currentVersion + '</p>'
            + '<button type="button" data-reload-detail class="mt-3 inline-flex items-center gap-2 rounded-xl border border-rose-300/40 bg-rose-300/10 px-3.5 py-2 text-xs font-bold text-rose-800 hover:bg-rose-300/20">'
            + icon('refresh', 14) + 'Muat Ulang Data Terbaru</button></div>';
    }

    async function submitAjaxForm(form) {
        const button = form.querySelector('button[type="submit"]');
        const originalLabel = button ? button.innerHTML : '';
        const formData = new FormData(form);
        const isClaimAttempt = formData.get('new_status') === 'IN_PROGRESS'
            && !form.querySelector('[name="technician_id"]');

        if (button) {
            button.disabled = true;
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf,
                },
                body: formData,
            });

            const payload = await response.json().catch(function () {
                return {};
            });

            if (!response.ok) {
                const alertTarget = document.getElementById('detailAlert') ? 'detailAlert' : 'assignAlert';

                if (response.status === 409 && alertTarget === 'detailAlert') {
                    if (isClaimAttempt) {
                        modalDirty = true;

                        toast(
                            'Tiket ini sudah diambil oleh teknisi lain. Status tiket diperbarui otomatis.',
                            'error',
                            'Gagal mengambil tiket',
                            2600
                        );

                        refreshTicketDetail();
                    } else {
                        showConflict(payload);
                        toast(payload.message || 'Tiket sudah diubah pengguna lain.', 'error', 'Data tidak sinkron');
                    }

                    return;
                }

                showAlert(alertTarget, payload.message || 'Terjadi kesalahan.', payload.errors);
                toast(payload.message || 'Terjadi kesalahan.', 'error');
                return;
            }

            modalDirty = true;

            if (modalKind === 'assign') {
                modalDirty = false;
                closeModal();
                window.location.reload();
                return;
            }

            if (payload.title) {
                modalTitle.textContent = payload.title;
            }

            if (payload.html) {
                modalBody.innerHTML = payload.html;
            }

            if (payload.notice) {
                window.SigapNotify?.show(payload.notice);
            } else if (payload.message) {
                toast(payload.message, 'success');
            }
        } catch (error) {
            showAlert('detailAlert', error.message || 'Tidak dapat terhubung ke server.', null);
        } finally {
            if (button) {
                button.disabled = false;
                button.innerHTML = originalLabel;
            }
        }
    }

    // Mobile sidebar.
    document.getElementById('mobileMenuBtn')?.addEventListener('click', function () {
        document.getElementById('sidebar')?.classList.remove('sidebar-mobile-hidden');
    });

    document.getElementById('sidebarCloseBtn')?.addEventListener('click', function () {
        if (window.innerWidth < 1024) {
            document.getElementById('sidebar')?.classList.add('sidebar-mobile-hidden');
        }
    });

    // Modal triggers.
    document.addEventListener('click', function (event) {
        const ticketTrigger = event.target.closest('[data-open-ticket]');
        if (ticketTrigger) {
            openModal('/app/tiket/' + ticketTrigger.dataset.openTicket, 'detail');
            return;
        }

        const assignTrigger = event.target.closest('[data-assign-ticket]');
        if (assignTrigger) {
            openModal('/app/admin/tiket/' + assignTrigger.dataset.assignTicket + '/assign', 'assign');
            return;
        }

        if (event.target.closest('[data-close-modal]')) {
            closeModal();
            return;
        }

        const reloadTrigger = event.target.closest('[data-reload-detail]');
        if (reloadTrigger) {
            refreshTicketDetail();
        }
    });

    overlay?.addEventListener('click', function (event) {
        if (event.target === overlay) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // AJAX forms inside the modal (comments, status changes, assignment).
    document.addEventListener('submit', function (event) {
        const form = event.target.closest('form[data-ajax]');

        if (!form) {
            return;
        }

        event.preventDefault();
        submitAjaxForm(form);
    });

    // Reopen a ticket after a non-JS form submission redirects back with a flash id.
    const openParam = window.__openTicket || new URLSearchParams(window.location.search).get('open');
    if (openParam) {
        openModal('/app/tiket/' + openParam, 'detail');
    }

    // Keep the admin status filter reactive like the former client-side view.
    document.getElementById('adminStatusFilter')?.addEventListener('change', function () {
        this.form?.submit();
    });
})();
