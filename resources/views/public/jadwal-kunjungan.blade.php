@extends('layouts.app')

@section('title', 'Jadwal Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Jadwal Kunjungan Aktif</h1>
        <p class="text-muted small mb-0">Daftar hari dan jam pelayanan kunjungan yang sedang dibuka.</p>
    </div>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelJadwalPublik">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pejabat / Karyawan</th>
                    <th>Bidang</th>
                    <th>Hari</th>
                    <th>Jam Pelayanan</th>
                    <th>Kuota</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jadwal as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $item->karyawan->user->name ?? '-' }}</td>
                        <td>{{ $item->karyawan->bidang ?? '-' }}</td>
                        <td><span class="badge text-bg-primary">{{ $item->hari }}</span></td>
                        <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }} WIB</td>
                        <td>{{ $item->kuota }} pemohon</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        ApiCrud.initStaticDataTable('#tabelJadwalPublik', {
            emptyText: 'Belum ada jadwal kunjungan yang aktif.'
        });
    });
</script>
@endpush