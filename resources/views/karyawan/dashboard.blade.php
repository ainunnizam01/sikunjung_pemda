@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Dashboard Karyawan</h1>
    <p class="text-muted small mb-0">Ringkasan kunjungan, jadwal, dan kegiatan Anda.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Total Kunjungan</div>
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
            <div class="text-muted small">Jadwal Aktif</div>
            <div class="h3 fw-bold text-success mb-0">{{ $jadwalAktif }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Total Kegiatan</div>
            <div class="h3 fw-bold text-info mb-0">{{ $totalKegiatan }}</div>
        </div>
    </div>
</div>

<div class="card p-4">
    <h2 class="h6 fw-bold mb-2">Akses Cepat</h2>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('karyawan.kunjungan.index') }}" class="btn btn-primary btn-sm">Daftar Kunjungan</a>
        <a href="{{ route('karyawan.setting.index') }}" class="btn btn-outline-primary btn-sm">Setting Kunjungan</a>
        <a href="{{ route('karyawan.kegiatan.index') }}" class="btn btn-outline-primary btn-sm">Kegiatan Saya</a>
    </div>
</div>
@endsection