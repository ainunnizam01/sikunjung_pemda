@extends('layouts.app')

@section('title', 'Dashboard Pemohon')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Dashboard Pemohon</h1>
    <p class="text-muted small mb-0">Ringkasan pengajuan kunjungan Anda.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Total Pengajuan</div>
            <div class="h3 fw-bold text-primary mb-0">{{ $totalKunjungan }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Menunggu</div>
            <div class="h3 fw-bold text-warning mb-0">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Disetujui</div>
            <div class="h3 fw-bold text-success mb-0">{{ $disetujui }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Selesai</div>
            <div class="h3 fw-bold text-secondary mb-0">{{ $selesai }}</div>
        </div>
    </div>
</div>

<div class="card p-4">
    <h2 class="h6 fw-bold mb-2">Akses Cepat</h2>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('pemohon.kunjungan.index') }}" class="btn btn-primary btn-sm">Kelola Kunjungan Saya</a>
        <a href="{{ route('pemohon.histori.index') }}" class="btn btn-outline-primary btn-sm">Lihat Histori Kunjungan</a>
    </div>
</div>
@endsection