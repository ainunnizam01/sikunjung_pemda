@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Daftar Kegiatan</h1>
        <p class="text-muted small mb-0">Kelola agenda kegiatan pejabat dan instansi.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnTambahKegiatan">
        + Tambah Kegiatan
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelKegiatanAdmin">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul Kegiatan</th>
                    <th>Penanggung Jawab</th>
                    <th>Tanggal & Jam</th>
                    <th>Lokasi</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Form Tambah / Edit -->
<div class="modal fade" id="modalKegiatan" tabindex="-1" aria-labelledby="modalKegiatanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formKegiatan">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalKegiatanLabel">Tambah Kegiatan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" data-form-error></div>
                    <input type="hidden" id="kegiatan_id">

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Kegiatan</label>
                        <input type="text" id="judul" name="judul" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="karyawan_id" class="form-label">Penanggung Jawab (Karyawan)</label>
                        <select id="karyawan_id" name="karyawan_id" class="form-select" required>
                            <option value="">-- Pilih Pejabat / Karyawan --</option>
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}">{{ $k->user->name ?? '-' }} ({{ $k->bidang }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" id="lokasi" name="lokasi" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jam_mulai" class="form-label">Jam Mulai</label>
                            <input type="time" id="jam_mulai" name="jam_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jam_selesai" class="form-label">Jam Selesai (Opsional)</label>
                            <input type="time" id="jam_selesai" name="jam_selesai" class="form-control">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanKegiatan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/api/v1/admin/kegiatan';
    const modalEl = document.getElementById('modalKegiatan');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('formKegiatan');
    const modalTitle = document.getElementById('modalKegiatanLabel');
    const idInput = document.getElementById('kegiatan_id');
    const btnSimpan = document.getElementById('btnSimpanKegiatan');

    const table = ApiCrud.initDataTable('#tabelKegiatanAdmin', {
        url: apiUrl,
        emptyText: 'Belum ada data kegiatan.',
        columns: [
            ApiCrud.rowNumberColumn(),
            {
                data: 'judul',
                render: (d, t, row) => `
                    <div class="fw-semibold">${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.deskripsi || '')}</div>
                `
            },
            {
                data: 'karyawan_nama',
                render: (d, t, row) => `
                    <div>${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.karyawan_bidang)}</div>
                `
            },
            {
                data: 'tanggal_label',
                render: (d, t, row) => {
                    const jam = row.jam_selesai ? `${row.jam_mulai} - ${row.jam_selesai} WIB` : `${row.jam_mulai || '-'} WIB`;
                    return `
                        <div>${ApiCrud.escapeHtml(d)}</div>
                        <div class="small text-muted">${ApiCrud.escapeHtml(jam)}</div>
                    `;
                }
            },
            { data: 'lokasi' },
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

    document.getElementById('btnTambahKegiatan').addEventListener('click', () => {
        ApiCrud.clearFormErrors(form);
        form.reset();
        idInput.value = '';
        modalTitle.textContent = 'Tambah Kegiatan';
        modal.show();
    });

    document.querySelector('#tabelKegiatanAdmin').addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-edit]');
        if (editBtn) {
            const row = JSON.parse(editBtn.dataset.edit);
            ApiCrud.clearFormErrors(form);
            idInput.value = row.id;
            form.judul.value = row.judul || '';
            form.karyawan_id.value = row.karyawan_id;
            form.tanggal.value = row.tanggal || '';
            form.jam_mulai.value = row.jam_mulai || '';
            form.jam_selesai.value = row.jam_selesai || '';
            form.lokasi.value = row.lokasi || '';
            form.deskripsi.value = row.deskripsi || '';
            modalTitle.textContent = 'Edit Kegiatan';
            modal.show();
            return;
        }

        const delBtn = e.target.closest('[data-delete]');
        if (delBtn) {
            const id = delBtn.dataset.delete;
            ApiCrud.confirmDelete('Yakin ingin menghapus kegiatan ini?', async () => {
                try {
                    const res = await ApiCrud.request(`${apiUrl}/${id}`, { method: 'DELETE' });
                    ApiCrud.showAlert(res.message || 'Kegiatan dihapus.', 'success');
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
        const url = id ? `${apiUrl}/${id}` : apiUrl;
        const method = id ? 'PUT' : 'POST';

        try {
            const res = await ApiCrud.request(url, { method, body: ApiCrud.formValues(form) });
            modal.hide();
            ApiCrud.showAlert(res.message || 'Kegiatan disimpan.', 'success');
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