@extends('layouts.app')

@section('title', 'Setting Kunjungan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Setting Kunjungan</h1>
        <p class="text-muted small mb-0">Atur hari, jam pelayanan, kuota, dan status aktif jadwal kunjungan.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnTambahSetting">
        + Tambah Jadwal
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelSettingAdmin">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pejabat / Karyawan</th>
                    <th>Hari</th>
                    <th>Jam Pelayanan</th>
                    <th>Kuota</th>
                    <th>Status</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Form Tambah / Edit -->
<div class="modal fade" id="modalSetting" tabindex="-1" aria-labelledby="modalSettingLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formSetting">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalSettingLabel">Tambah Jadwal Kunjungan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" data-form-error></div>
                    <input type="hidden" id="setting_id">

                    <div class="mb-3">
                        <label for="karyawan_id" class="form-label">Pejabat / Karyawan</label>
                        <select id="karyawan_id" name="karyawan_id" class="form-select" required>
                            <option value="">-- Pilih Pejabat --</option>
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}">{{ $k->user->name ?? '-' }} ({{ $k->bidang }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="hari" class="form-label">Hari</label>
                            <select id="hari" name="hari" class="form-select" required>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="kuota" class="form-label">Kuota Pemohon</label>
                            <input type="number" id="kuota" name="kuota" class="form-control" min="1" value="5" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jam_mulai" class="form-label">Jam Mulai</label>
                            <input type="time" id="jam_mulai" name="jam_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jam_selesai" class="form-label">Jam Selesai</label>
                            <input type="time" id="jam_selesai" name="jam_selesai" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_aktif" name="is_aktif" value="1" checked>
                        <label class="form-check-label" for="is_aktif">Jadwal Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanSetting">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/api/v1/admin/setting-kunjungan';
    const modalEl = document.getElementById('modalSetting');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('formSetting');
    const modalTitle = document.getElementById('modalSettingLabel');
    const idInput = document.getElementById('setting_id');
    const btnSimpan = document.getElementById('btnSimpanSetting');

    const table = ApiCrud.initDataTable('#tabelSettingAdmin', {
        url: apiUrl,
        emptyText: 'Belum ada jadwal kunjungan.',
        columns: [
            ApiCrud.rowNumberColumn(),
            {
                data: 'karyawan_nama',
                render: (d, t, row) => `
                    <div class="fw-semibold">${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.karyawan_bidang)}</div>
                `
            },
            { data: 'hari', render: (d) => `<span class="badge text-bg-primary">${ApiCrud.escapeHtml(d)}</span>` },
            { data: null, render: (d, t, row) => `${ApiCrud.escapeHtml(row.jam_mulai)} - ${ApiCrud.escapeHtml(row.jam_selesai)} WIB` },
            { data: 'kuota', render: (d) => `${ApiCrud.escapeHtml(d)} pemohon` },
            {
                data: 'is_aktif',
                render: (d) => d
                    ? '<span class="badge text-bg-success">Aktif</span>'
                    : '<span class="badge text-bg-secondary">Nonaktif</span>'
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, row) => {
                    const payload = ApiCrud.escapeHtml(JSON.stringify(row));
                    return `
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-edit="${payload}">Edit</button>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-delete="${row.id}">Hapus</button>
                        </div>
                    `;
                }
            }
        ]
    });

    document.getElementById('btnTambahSetting').addEventListener('click', () => {
        ApiCrud.clearFormErrors(form);
        form.reset();
        idInput.value = '';
        form.is_aktif.checked = true;
        modalTitle.textContent = 'Tambah Jadwal Kunjungan';
        modal.show();
    });

    document.querySelector('#tabelSettingAdmin').addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-edit]');
        if (editBtn) {
            const row = JSON.parse(editBtn.dataset.edit);
            ApiCrud.clearFormErrors(form);
            idInput.value = row.id;
            form.karyawan_id.value = row.karyawan_id;
            form.hari.value = row.hari;
            form.jam_mulai.value = row.jam_mulai;
            form.jam_selesai.value = row.jam_selesai;
            form.kuota.value = row.kuota;
            form.is_aktif.checked = Boolean(row.is_aktif);
            modalTitle.textContent = 'Edit Jadwal Kunjungan';
            modal.show();
            return;
        }

        const delBtn = e.target.closest('[data-delete]');
        if (delBtn) {
            const id = delBtn.dataset.delete;
            ApiCrud.confirmDelete('Yakin ingin menghapus jadwal kunjungan ini?', async () => {
                try {
                    const res = await ApiCrud.request(`${apiUrl}/${id}`, { method: 'DELETE' });
                    ApiCrud.showAlert(res.message || 'Jadwal dihapus.', 'success');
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

        const body = ApiCrud.formValues(form);
        body.is_aktif = form.is_aktif.checked ? 1 : 0;

        const id = idInput.value;
        const url = id ? `${apiUrl}/${id}` : apiUrl;
        const method = id ? 'PUT' : 'POST';

        try {
            const res = await ApiCrud.request(url, { method, body });
            modal.hide();
            ApiCrud.showAlert(res.message || 'Jadwal disimpan.', 'success');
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