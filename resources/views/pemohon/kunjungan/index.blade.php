@extends('layouts.app')

@section('title', 'Kunjungan Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Kunjungan Saya</h1>
        <p class="text-muted small mb-0">Ajukan, ubah, atau batalkan jadwal kunjungan Anda.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnTambahKunjungan">
        + Ajukan Kunjungan
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelKunjunganPemohon">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Pejabat Tujuan</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Form Tambah / Edit -->
<div class="modal fade" id="modalKunjungan" tabindex="-1" aria-labelledby="modalKunjunganLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formKunjungan">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalKunjunganLabel">Ajukan Kunjungan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" data-form-error></div>
                    <input type="hidden" id="kunjungan_id">

                    <div class="mb-3">
                        <label for="karyawan_id" class="form-label">Pejabat / Karyawan Tujuan</label>
                        <select id="karyawan_id" name="karyawan_id" class="form-select" required>
                            <option value="">-- Pilih Pejabat --</option>
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}">
                                    {{ $k->user->name ?? '-' }} ({{ $k->bidang }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jam_kunjungan" class="form-label">Jam Kunjungan</label>
                            <input type="time" id="jam_kunjungan" name="jam_kunjungan" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keperluan" class="form-label">Keperluan</label>
                        <input type="text" id="keperluan" name="keperluan" class="form-control" placeholder="Contoh: Koordinasi kerja praktik" required>
                    </div>

                    <div class="mb-0">
                        <label for="catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea id="catatan" name="catatan" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanKunjungan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/api/v1/pemohon/kunjungan';
    const modalEl = document.getElementById('modalKunjungan');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const form = document.getElementById('formKunjungan');
    const modalTitle = document.getElementById('modalKunjunganLabel');
    const idInput = document.getElementById('kunjungan_id');
    const btnSimpan = document.getElementById('btnSimpanKunjungan');

    const statusBadge = (status) => {
        const map = { disetujui: 'success', ditolak: 'danger', selesai: 'secondary', menunggu: 'warning' };
        const color = map[status] || 'secondary';
        const label = status ? status.charAt(0).toUpperCase() + status.slice(1) : '-';
        return `<span class="badge text-bg-${color}">${ApiCrud.escapeHtml(label)}</span>`;
    };

    const table = ApiCrud.initDataTable('#tabelKunjunganPemohon', {
        url: apiUrl,
        emptyText: 'Belum ada pengajuan kunjungan.',
        columns: [
            ApiCrud.rowNumberColumn(),
            { data: 'tanggal_label' },
            { data: 'jam_kunjungan', render: (d) => `${ApiCrud.escapeHtml(d)} WIB` },
            {
                data: 'karyawan_nama',
                render: (d, t, row) => `
                    <div class="fw-semibold">${ApiCrud.escapeHtml(d)}</div>
                    <div class="small text-muted">${ApiCrud.escapeHtml(row.karyawan_bidang)}</div>
                `
            },
            { data: 'keperluan' },
            { data: 'status', render: (d) => statusBadge(d) },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, row) => {
                    if (row.status !== 'menunggu') {
                        return '<span class="text-muted small">Terkunci</span>';
                    }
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

    document.getElementById('btnTambahKunjungan').addEventListener('click', () => {
        ApiCrud.clearFormErrors(form);
        form.reset();
        idInput.value = '';
        modalTitle.textContent = 'Ajukan Kunjungan';
        modal.show();
    });

    document.querySelector('#tabelKunjunganPemohon').addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-edit]');
        if (editBtn) {
            const row = JSON.parse(editBtn.dataset.edit);
            ApiCrud.clearFormErrors(form);
            idInput.value = row.id;
            form.karyawan_id.value = row.karyawan_id;
            form.tanggal_kunjungan.value = row.tanggal_kunjungan || '';
            form.jam_kunjungan.value = row.jam_kunjungan || '';
            form.keperluan.value = row.keperluan || '';
            form.catatan.value = row.catatan || '';
            modalTitle.textContent = 'Edit Pengajuan Kunjungan';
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
        const url = id ? `${apiUrl}/${id}` : apiUrl;
        const method = id ? 'PUT' : 'POST';

        try {
            const res = await ApiCrud.request(url, { method, body: ApiCrud.formValues(form) });
            modal.hide();
            ApiCrud.showAlert(res.message || 'Berhasil disimpan.', 'success');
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