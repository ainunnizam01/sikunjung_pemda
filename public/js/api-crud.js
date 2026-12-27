window.ApiCrud = (() => {
    const csrfToken = () =>
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const escapeHtml = (value) => {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    };

    const showAlert = (message, type = 'success') => {
        const container = document.querySelector('main') || document.body;
        const wrapper = document.createElement('div');
        wrapper.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${escapeHtml(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        `;
        const alertEl = wrapper.firstElementChild;
        container.prepend(alertEl);
        setTimeout(() => {
            try {
                bootstrap.Alert.getOrCreateInstance(alertEl).close();
            } catch (_) {
                alertEl.remove();
            }
        }, 4000);
    };

    const clearFormErrors = (form) => {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        const box = form.querySelector('[data-form-error]');
        if (box) {
            box.classList.add('d-none');
            box.innerHTML = '';
        }
    };

    const showFormErrors = (form, err) => {
        const box = form.querySelector('[data-form-error]');
        const errors = err?.errors || null;
        if (errors && typeof errors === 'object') {
            const list = [];
            Object.entries(errors).forEach(([field, msgs]) => {
                const input = form.querySelector(`[name="${field}"]`);
                if (input) input.classList.add('is-invalid');
                (Array.isArray(msgs) ? msgs : [msgs]).forEach((m) => list.push(`<li>${escapeHtml(m)}</li>`));
            });
            if (box) {
                box.innerHTML = `<ul class="mb-0 ps-3">${list.join('')}</ul>`;
                box.classList.remove('d-none');
                return;
            }
        }
        if (box) {
            box.textContent = err?.message || 'Terjadi kesalahan. Silakan periksa kembali input Anda.';
            box.classList.remove('d-none');
        } else {
            showAlert(err?.message || 'Terjadi kesalahan.', 'danger');
        }
    };

    const setButtonLoading = (btn, isLoading) => {
        if (!btn) return;
        if (isLoading) {
            btn.dataset.originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status"></span>Menyimpan...`;
        } else {
            btn.disabled = false;
            if (btn.dataset.originalText) {
                btn.innerHTML = btn.dataset.originalText;
            }
        }
    };

    const formValues = (form) => {
        const data = {};
        new FormData(form).forEach((val, key) => {
            data[key] = val;
        });
        return data;
    };

    const request = async (url, options = {}) => {
        const method = (options.method || 'GET').toUpperCase();
        const headers = {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
            ...(options.headers || {}),
        };

        let body = options.body;
        if (body && typeof body === 'object' && !(body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
            body = JSON.stringify(body);
        }

        const res = await fetch(url, {
            method,
            headers,
            credentials: 'same-origin',
            body: method === 'GET' || method === 'HEAD' ? undefined : body,
        });

        const payload = await res.json().catch(() => ({}));
        if (!res.ok) {
            const error = new Error(payload.message || `Request gagal (${res.status}).`);
            error.status = res.status;
            error.errors = payload.errors || null;
            throw error;
        }
        return payload;
    };

    const confirmDelete = (message, onConfirm) => {
        if (window.confirm(message || 'Yakin ingin menghapus data ini?')) {
            onConfirm();
        }
    };

    const rowNumberColumn = () => ({
        data: null,
        orderable: false,
        searchable: false,
        width: '50px',
        render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1,
    });

    const initStaticDataTable = (selector, opts = {}) => {
        if (!window.jQuery || !jQuery.fn.DataTable) return null;
        return jQuery(selector).DataTable({
            language: {
                emptyTable: opts.emptyText || 'Belum ada data.',
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                zeroRecords: 'Data tidak ditemukan.',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
            },
        });
    };

    const initDataTable = (selector, opts = {}) => {
        if (!window.jQuery || !jQuery.fn.DataTable) return null;
        return jQuery(selector).DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            ordering: false,
            ajax: (dtParams, callback) => {
                const page = Math.floor(dtParams.start / dtParams.length) + 1;
                const params = new URLSearchParams({
                    page: String(page),
                    per_page: String(dtParams.length),
                    q: dtParams.search?.value || '',
                });
                request(`${opts.url}?${params.toString()}`)
                    .then((res) => {
                        const total = res.meta?.total ?? 0;
                        const recordsTotal = res.meta?.records_total ?? total;
                        callback({
                            draw: dtParams.draw,
                            recordsTotal,
                            recordsFiltered: total,
                            data: res.data || [],
                        });
                    })
                    .catch((err) => {
                        showAlert(err.message, 'danger');
                        callback({
                            draw: dtParams.draw,
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: [],
                        });
                    });
            },
            columns: opts.columns || [],
            language: {
                emptyTable: opts.emptyText || 'Belum ada data.',
                processing: 'Memuat data...',
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                zeroRecords: 'Data tidak ditemukan.',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
            },
        });
    };

    return {
        escapeHtml,
        showAlert,
        clearFormErrors,
        showFormErrors,
        setButtonLoading,
        formValues,
        request,
        confirmDelete,
        rowNumberColumn,
        initStaticDataTable,
        initDataTable,
    };
})();