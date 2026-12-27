@extends('layouts.app')

@section('title', 'Setting Kunjungan Saya')

@section('content')
<h1 class="h4 fw-bold mb-3">Setting Kunjungan Saya</h1>
<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Hari</th>
                    <th>Jam Pelayanan</th>
                    <th>Kuota</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($setting as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->hari }}</td>
                        <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }} WIB</td>
                        <td>{{ $item->kuota }} pemohon</td>
                        <td>
                            <span class="badge text-bg-{{ $item->is_aktif ? 'success' : 'secondary' }}">
                                {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada jadwal kunjungan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection