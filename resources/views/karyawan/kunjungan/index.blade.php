@extends('layouts.app')

@section('title', 'Kunjungan Masuk')

@section('content')
<div class="mb-3">
    <h1 class="h4 fw-bold mb-1">Kunjungan Masuk</h1>
    <p class="text-muted small mb-0">Daftar pengajuan kunjungan yang ditujukan kepada Anda.</p>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelKunjunganKaryawan">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pemohon / Instansi</th>
                    <th>Jadwal</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Ubah Status -->
<div class="modal fade" id="modalStatusKaryawan" tabindex="-1" aria-labelledby="modalStatusKaryawanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formStatusKaryawan">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalStatusKaryawanLabel">Ubah Status Kunjungan</h2>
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
                        <label for="catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea id="catatan" name="catatan" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanStatus">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/api/v1/karyawan/kunjungan';
    const modalEl = document.getElementById('modalStatusKaryawan');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('formStatusKaryawan');
    const idInput = document.getElementById('kunjungan_id');
    const btnSimpan = document.getElementById('btnSimpanStatus');

    const statusBadge = (status) => {
        const map = { disetujui: 'success', ditolak: 'danger', selesai: 'secondary', menunggu: 'warning' };
        const color = map[status] || 'secondary';
        const label = status ? status.charAt(0).toUpperCase() + status.slice(1) : '-';
        return `<span class="badge text-bg-${color}">${ApiCrud.escapeHtml(label)}</span>`;
    };

    const table = ApiCrud.initDataTable('#tabelKunjunganKaryawan', {
        url: apiUrl,
        emptyText: 'Belum ada kunjungan masuk.',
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
                    return `<button type="button" class="btn btn-outline-primary btn-sm" data-status="${payload}">Ubah Status</button>`;
                }
            }
        ]
    });

    document.querySelector('#tabelKunjunganKaryawan').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-status]');
        if (!btn) return;
        const row = JSON.parse(btn.dataset.status);
        ApiCrud.clearFormErrors(form);
        idInput.value = row.id;
        form.status.value = row.status || 'menunggu';
        form.catatan.value = row.catatan || '';
        modal.show();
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