@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Dashboard Admin</h1>
    <p class="text-muted small mb-0">Ringkasan data operasional SI Kunjung Pemda.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-xl">
        <div class="card p-3">
            <div class="text-muted small">Total Karyawan</div>
            <div class="h3 fw-bold text-primary mb-0">{{ $totalKaryawan }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl">
        <div class="card p-3">
            <div class="text-muted small">Total Kunjungan</div>
            <div class="h3 fw-bold text-dark mb-0">{{ $totalKunjungan }}</div>
        </div>
    </div>
    <div class="col-md-4 col-xl">
        <div class="card p-3">
            <div class="text-muted small">Menunggu</div>
            <div class="h3 fw-bold text-warning mb-0">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="card p-3">
            <div class="text-muted small">Jadwal Aktif</div>
            <div class="h3 fw-bold text-success mb-0">{{ $jadwalAktif }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="card p-3">
            <div class="text-muted small">Total Kegiatan</div>
            <div class="h3 fw-bold text-info mb-0">{{ $totalKegiatan }}</div>
        </div>
    </div>
</div>

<div class="card p-4">
    <h2 class="h6 fw-bold mb-2">Menu Pengelolaan</h2>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.karyawan.index') }}" class="btn btn-primary btn-sm">Data Karyawan</a>
        <a href="{{ route('admin.kunjungan.index') }}" class="btn btn-outline-primary btn-sm">Pengajuan Kunjungan</a>
        <a href="{{ route('admin.setting-kunjungan.index') }}" class="btn btn-outline-primary btn-sm">Setting Kunjungan</a>
        <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-primary btn-sm">Kegiatan</a>
    </div>
</div>
@endsection