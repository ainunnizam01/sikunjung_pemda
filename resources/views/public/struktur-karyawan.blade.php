@extends('layouts.app')

@section('title', 'Struktur Karyawan')

@section('content')
<div class="mb-3">
    <h1 class="h4 fw-bold mb-1">Struktur Karyawan</h1>
    <p class="text-muted small mb-0">Daftar pejabat dan staf penerima kunjungan instansi.</p>
</div>

<div class="row g-3">
    @forelse ($karyawan as $item)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 p-4">
                <div class="d-flex flex-column gap-1">
                    <span class="badge text-bg-light text-primary align-self-start mb-1">{{ $item->bidang }}</span>
                    <h2 class="h6 fw-bold mb-0">{{ $item->user->name ?? '-' }}</h2>
                    <div class="text-muted small">{{ $item->jabatan }}</div>
                    <div class="small text-secondary mt-2">NIP: {{ $item->nip }}</div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-4 text-center text-muted">
                Belum ada data karyawan yang ditampilkan.
            </div>
        </div>
    @endforelse
</div>
@endsection