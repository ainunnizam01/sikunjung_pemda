@extends('layouts.app')

@section('title', 'Histori Kunjungan')

@section('content')
<div class="mb-3">
    <h1 class="h4 fw-bold mb-1">Histori Kunjungan</h1>
    <p class="text-muted small mb-0">Riwayat lengkap kunjungan Anda.</p>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelHistoriPemohon">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Pejabat Tujuan</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($histori as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->tanggal_kunjungan?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>{{ substr($item->jam_kunjungan, 0, 5) }} WIB</td>
                        <td>{{ $item->karyawan->user->name ?? '-' }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>
                            <span class="badge text-bg-{{ match($item->status) {
                                'disetujui' => 'success',
                                'ditolak' => 'danger',
                                'selesai' => 'secondary',
                                default => 'warning',
                            } }}">{{ ucfirst($item->status) }}</span>
                        </td>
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
        ApiCrud.initStaticDataTable('#tabelHistoriPemohon', {
            emptyText: 'Belum ada histori kunjungan.'
        });
    });
</script>
@endpush