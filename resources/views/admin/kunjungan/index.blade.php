@extends('layouts.app')

@section('title', 'Pengajuan Kunjungan')

@section('content')
<div class="mb-3">
    <h1 class="h4 fw-bold mb-1">Pengajuan Kunjungan</h1>
    <p class="text-muted small mb-0">Verifikasi status pengajuan kunjungan dari seluruh pemohon.</p>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelKunjunganAdmin">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pemohon / Instansi</th>
                    <th>Pejabat Tujuan</th>
                    <th>Jadwal</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Ubah Status -->
<div class="modal fade" id="modalStatusKunjungan" tabindex="-1" aria-labelledby="modalStatusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formStatusKunjungan">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalStatusLabel">Ubah Status Kunjungan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" data-form-error></div>
                    <input type="hidden" id="kunjungan_id">

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Kunjungan</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="menunggu">Menunggu</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="catatan" class="form-label">Catatan Admin (Opsional)</label>
                        <textarea id="catatan" name="catatan" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanStatus">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/api/v1/admin/kunjungan';
    const modalEl = document.getElementById('modalStatusKunjungan');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('formStatusKunjungan');
    const idInput = document.getElementById('kunjungan_id');
    const btnSimpan = document.getElementById('btnSimpanStatus');

    const statusBadge = (status) => {
        const map = { disetujui: 'success', ditolak: 'danger', selesai: 'secondary', menunggu: 'warning' };
        const color = map[status] || 'secondary';
        const label = status ? status.charAt(0).toUpperCase() + status.slice(1) : '-';
        return `<span class="badge text-bg-${color}">${ApiCrud.escapeHtml(label)}</span>`;
    };

    const table = ApiCrud.initDataTable('#tabelKunjunganAdmin', {
        url: apiUrl,
        emptyText: 'Belum ada pengajuan kunjungan.',
        columns: [
            ApiCrud.rowNumberColumn(),
            {
                data: 'pemohon_nama',
                render: (d, t, row) => `
                    <div class="fw-semibold">${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.pemohon_instansi)}</div>
                `
            },
            {
                data: 'karyawan_nama',
                render: (d, t, row) => `
                    <div class="fw-semibold">${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.karyawan_bidang)}</div>
                `
            },
            {
                data: 'tanggal_label',
                render: (d, t, row) => `
                    <div>${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.jam_kunjungan)} WIB</div>
                `
            },
            { data: 'keperluan' },
            { data: 'status', render: (d) => statusBadge(d) },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, row) => {
                    const payload = ApiCrud.escapeHtml(JSON.stringify(row));
                    return `
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-status="${payload}">Status</button>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-delete="${row.id}">Hapus</button>
                        </div>
                    `;
                }
            }
        ]
    });

    document.querySelector('#tabelKunjunganAdmin').addEventListener('click', (e) => {
        const statusBtn = e.target.closest('[data-status]');
        if (statusBtn) {
            const row = JSON.parse(statusBtn.dataset.status);
            ApiCrud.clearFormErrors(form);
            idInput.value = row.id;
            form.status.value = row.status || 'menunggu';
            form.catatan.value = row.catatan || '';
            modal.show();
            return;
        }

        const delBtn = e.target.closest('[data-delete]');
        if (delBtn) {
            const id = delBtn.dataset.delete;
            ApiCrud.confirmDelete('Yakin ingin menghapus pengajuan kunjungan ini?', async () => {
                try {
                    const res = await ApiCrud.request(`${apiUrl}/${id}`, { method: 'DELETE' });
                    ApiCrud.showAlert(res.message || 'Data dihapus.', 'success');
                    table.ajax.reload(null, false);
                } catch (err) {
                    ApiCrud.showAlert(err.message, 'danger');
                }
            });
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        ApiCrud.clearFormErrors(form);
        ApiCrud.setButtonLoading(btnSimpan, true);

        const id = idInput.value;
        try {
            const res = await ApiCrud.request(`${apiUrl}/${id}`, {
                method: 'PUT',
                body: ApiCrud.formValues(form),
            });
            modal.hide();
            ApiCrud.showAlert(res.message || 'Status diperbarui.', 'success');
            table.ajax.reload(null, false);
        } catch (err) {
            ApiCrud.showFormErrors(form, err);
        } finally {
            ApiCrud.setButtonLoading(btnSimpan, false);
        }
    });
});
</script>
@endpush