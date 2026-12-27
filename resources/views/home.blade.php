@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="row g-4 align-items-stretch">
    <div class="col-lg-8">
        <div class="card h-100 border-0 bg-primary text-white p-4 p-md-5">
            <div class="card-body d-flex flex-column justify-content-center p-0">
                <span class="badge bg-white text-primary align-self-start mb-3">Layanan Publik Terpadu</span>
                <h1 class="fw-bold mb-3">Selamat Datang di {{ config('app.name') }}</h1>
                <p class="lead opacity-90 mb-4">
                    Ajukan jadwal kunjungan instansi pemerintahan secara online, pantau status persetujuan, dan lihat struktur pejabat penerima kunjungan dengan mudah.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a href="{{ route('daftar') }}" class="btn btn-light text-primary fw-semibold px-4">Daftar sebagai Pemohon</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light px-4">Masuk</a>
                    @else
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light text-primary fw-semibold px-4">Buka Dashboard Admin</a>
                        @elseif (auth()->user()->isKaryawan())
                            <a href="{{ route('karyawan.dashboard') }}" class="btn btn-light text-primary fw-semibold px-4">Buka Dashboard Karyawan</a>
                        @else
                            <a href="{{ route('pemohon.dashboard') }}" class="btn btn-light text-primary fw-semibold px-4">Buka Dashboard Pemohon</a>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-flex flex-column gap-4">
        <div class="card p-4 flex-fill">
            <div class="text-muted small mb-1">Pejabat / Karyawan Terdaftar</div>
            <div class="display-5 fw-bold text-primary mb-2">{{ $totalKaryawan }}</div>
            <a href="{{ route('struktur-karyawan') }}" class="text-decoration-none small fw-semibold">Lihat struktur karyawan &rarr;</a>
        </div>
        <div class="card p-4 flex-fill">
            <div class="text-muted small mb-1">Jadwal Kunjungan Aktif</div>
            <div class="display-5 fw-bold text-primary mb-2">{{ $jadwalAktif }}</div>
            <a href="{{ route('jadwal-kunjungan') }}" class="text-decoration-none small fw-semibold">Lihat jadwal kunjungan &rarr;</a>
        </div>
    </div>
</div>
@endsection