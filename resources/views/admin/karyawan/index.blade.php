@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Data Karyawan</h1>
        <p class="text-muted small mb-0">Kelola akun login serta profil pejabat penerima kunjungan.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnTambahKaryawan">
        + Tambah Karyawan
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelKaryawanAdmin">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama / Email</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Bidang</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Form Tambah / Edit -->
<div class="modal fade" id="modalKaryawan" tabindex="-1" aria-labelledby="modalKaryawanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formKaryawan">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalKaryawanLabel">Tambah Karyawan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" data-form-error></div>
                    <input type="hidden" id="karyawan_id">

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Login</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" id="nip" name="nip" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" id="jabatan" name="jabatan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="bidang" class="form-label">Bidang</label>
                            <input type="text" id="bidang" name="bidang" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="password" class="form-label">Kata Sandi <span class="text-muted small" id="passwordHint">(Wajib, min. 8 karakter)</span></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanKaryawan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/api/v1/admin/karyawan';
    const modalEl = document.getElementById('modalKaryawan');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('formKaryawan');
    const modalTitle = document.getElementById('modalKaryawanLabel');
    const idInput = document.getElementById('karyawan_id');
    const passwordInput = document.getElementById('password');
    const passwordHint = document.getElementById('passwordHint');
    const btnSimpan = document.getElementById('btnSimpanKaryawan');

    const table = ApiCrud.initDataTable('#tabelKaryawanAdmin', {
        url: apiUrl,
        emptyText: 'Belum ada data karyawan.',
        columns: [
            ApiCrud.rowNumberColumn(),
            {
                data: 'name',
                render: (d, t, row) => `
                    <div class="fw-semibold">${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.email)}</div>
                `
            },
            { data: 'nip' },
            { data: 'jabatan' },
            { data: 'bidang', render: (d) => `<span class="badge text-bg-light text-primary">${ApiCrud.escapeHtml(d)}</span>` },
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

    document.getElementById('btnTambahKaryawan').addEventListener('click', () => {
        ApiCrud.clearFormErrors(form);
        form.reset();
        idInput.value = '';
        passwordInput.required = true;
        passwordHint.textContent = '(Wajib, min. 8 karakter)';
        modalTitle.textContent = 'Tambah Karyawan';
        modal.show();
    });

    document.querySelector('#tabelKaryawanAdmin').addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-edit]');
        if (editBtn) {
            const row = JSON.parse(editBtn.dataset.edit);
            ApiCrud.clearFormErrors(form);
            form.reset();
            idInput.value = row.id;
            form.name.value = row.name || '';
            form.email.value = row.email || '';
            form.nip.value = row.nip || '';
            form.jabatan.value = row.jabatan || '';
            form.bidang.value = row.bidang || '';
            passwordInput.required = false;
            passwordHint.textContent = '(Kosongkan jika tidak diubah)';
            modalTitle.textContent = 'Edit Data Karyawan';
            modal.show();
            return;
        }

        const delBtn = e.target.closest('[data-delete]');
        if (delBtn) {
            const id = delBtn.dataset.delete;
            ApiCrud.confirmDelete('Yakin ingin menghapus data karyawan beserta akun loginnya?', async () => {
                try {
                    const res = await ApiCrud.request(`${apiUrl}/${id}`, { method: 'DELETE' });
                    ApiCrud.showAlert(res.message || 'Data karyawan dihapus.', 'success');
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
            ApiCrud.showAlert(res.message || 'Data karyawan disimpan.', 'success');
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