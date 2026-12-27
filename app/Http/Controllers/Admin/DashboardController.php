<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Kegiatan;
use App\Models\Kunjungan;
use App\Models\SettingKunjungan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalKaryawan = Karyawan::count();
        $totalKunjungan = Kunjungan::count();
        $menunggu = Kunjungan::where('status', 'menunggu')->count();
        $jadwalAktif = SettingKunjungan::where('is_aktif', true)->count();
        $totalKegiatan = Kegiatan::count();

        return view('admin.dashboard', compact(
            'totalKaryawan',
            'totalKunjungan',
            'menunggu',
            'jadwalAktif',
            'totalKegiatan'
        ));
    }
}