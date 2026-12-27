<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SI Kunjung Pemda') &middot; {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.2.2/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --dx-bg: #f1f5f9;
            --dx-sidebar: #0f172a;
            --dx-sidebar-hover: rgba(59, 130, 246, 0.14);
            --dx-primary: #2563eb;
            --dx-card-shadow: 0 1px 3px rgba(15, 23, 42, .06), 0 4px 12px rgba(15, 23, 42, .04);
        }
        body {
            background-color: var(--dx-bg);
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .dx-wrapper { display: flex; min-height: 100vh; }
        .dx-sidebar {
            width: 260px;
            background: var(--dx-sidebar);
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: margin-left .2s ease;
        }
        .dx-brand {
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
            display: block;
        }
        .dx-nav-label {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #64748b;
            padding: 1rem 1.5rem .35rem;
            font-weight: 600;
        }
        .dx-nav-link {
            display: flex;
            align-items: center;
            padding: .6rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: .9rem;
            border-left: 3px solid transparent;
            transition: all .15s ease;
        }
        .dx-nav-link:hover {
            background: var(--dx-sidebar-hover);
            color: #fff;
        }
        .dx-nav-link.active {
            background: var(--dx-sidebar-hover);
            color: #60a5fa;
            border-left-color: #3b82f6;
            font-weight: 600;
        }
        .dx-main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .dx-topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .dx-content { padding: 1.5rem; flex: 1; }
        .card {
            border: 0;
            border-radius: .85rem;
            box-shadow: var(--dx-card-shadow);
        }
        .dt-container .table {
            margin-top: .75rem !important;
            margin-bottom: .75rem !important;
        }
        @media (max-width: 991.98px) {
            .dx-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 1040;
                margin-left: -260px;
            }
            .dx-sidebar.show { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="dx-wrapper">
    <aside class="dx-sidebar" id="dxSidebar">
        <a href="{{ route('home') }}" class="dx-brand">
            {{ config('app.name') }}
        </a>

        <div class="flex-grow-1 overflow-auto pb-3">
            @auth
                @if (auth()->user()->isAdmin())
                    <div class="dx-nav-label">Menu Admin</div>
                    <a class="dx-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="dx-nav-link {{ request()->routeIs('admin.karyawan.*') ? 'active' : '' }}" href="{{ route('admin.karyawan.index') }}">Karyawan</a>
                    <a class="dx-nav-link {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}" href="{{ route('admin.kunjungan.index') }}">Pengajuan Kunjungan</a>
                    <a class="dx-nav-link {{ request()->routeIs('admin.setting-kunjungan.*') ? 'active' : '' }}" href="{{ route('admin.setting-kunjungan.index') }}">Setting Kunjungan</a>
                    <a class="dx-nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}" href="{{ route('admin.kegiatan.index') }}">Kegiatan</a>
                @elseif (auth()->user()->isKaryawan())
                    <div class="dx-nav-label">Menu Karyawan</div>
                    <a class="dx-nav-link {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}" href="{{ route('karyawan.dashboard') }}">Dashboard</a>
                    <a class="dx-nav-link {{ request()->routeIs('karyawan.kunjungan.*') ? 'active' : '' }}" href="{{ route('karyawan.kunjungan.index') }}">Kunjungan</a>
                    <a class="dx-nav-link {{ request()->routeIs('karyawan.setting.*') ? 'active' : '' }}" href="{{ route('karyawan.setting.index') }}">Setting Kunjungan</a>
                    <a class="dx-nav-link {{ request()->routeIs('karyawan.kegiatan.*') ? 'active' : '' }}" href="{{ route('karyawan.kegiatan.index') }}">Kegiatan</a>
                @else
                    <div class="dx-nav-label">Menu Pemohon</div>
                    <a class="dx-nav-link {{ request()->routeIs('pemohon.dashboard') ? 'active' : '' }}" href="{{ route('pemohon.dashboard') }}">Dashboard</a>
                    <a class="dx-nav-link {{ request()->routeIs('pemohon.kunjungan.*') ? 'active' : '' }}" href="{{ route('pemohon.kunjungan.index') }}">Kunjungan Saya</a>
                    <a class="dx-nav-link {{ request()->routeIs('pemohon.histori.*') ? 'active' : '' }}" href="{{ route('pemohon.histori.index') }}">Histori Kunjungan</a>
                @endif
            @endauth

            <div class="dx-nav-label">Publik</div>
            <a class="dx-nav-link {{ request()->routeIs('jadwal-kunjungan') ? 'active' : '' }}" href="{{ route('jadwal-kunjungan') }}">Jadwal Kunjungan</a>
            <a class="dx-nav-link {{ request()->routeIs('struktur-karyawan') ? 'active' : '' }}" href="{{ route('struktur-karyawan') }}">Struktur Karyawan</a>
        </div>
    </aside>

    <div class="dx-main">
        <header class="dx-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="document.getElementById('dxSidebar').classList.toggle('show')">
                    Menu
                </button>
                <span class="fw-semibold text-secondary small d-none d-sm-inline">@yield('title', 'Dashboard')</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                @auth
                    <div class="text-end small">
                        <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                        <span class="badge text-bg-primary">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                    </form>
                @else
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('daftar') }}">Daftar</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </header>

        <main class="dx-content">
            @include('partials.flash')
            @include('partials.errors')
            <div id="api-alert-container"></div>
            @yield('content')
        </main>

        <footer class="text-center text-muted small py-3 border-top bg-white">
            &copy; {{ date('Y') }} {{ config('app.name') }} &middot; Sistem Layanan Kunjungan Instansi Pemerintahan
        </footer>
    </div>
</div>

@auth
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="confirmDeleteModalLabel">Konfirmasi Hapus</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" data-confirm-message>Apakah Anda yakin ingin menghapus data ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" data-confirm-submit>Hapus</button>
            </div>
        </div>
    </div>
</div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@2.2.2/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.2.2/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('js/api-crud.js') }}"></script>
@stack('scripts')
</body>
</html>