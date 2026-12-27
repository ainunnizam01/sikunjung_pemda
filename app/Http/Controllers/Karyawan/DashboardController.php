<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Kunjungan;
use App\Models\SettingKunjungan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $karyawan = $request->user()->karyawan;

        $totalKunjungan = $karyawan ? Kunjungan::where('karyawan_id', $karyawan->id)->count() : 0;
        $menunggu = $karyawan ? Kunjungan::where('karyawan_id', $karyawan->id)->where('status', 'menunggu')->count() : 0;
        $jadwalAktif = $karyawan ? SettingKunjungan::where('karyawan_id', $karyawan->id)->where('is_aktif', true)->count() : 0;
        $totalKegiatan = $karyawan ? Kegiatan::where('karyawan_id', $karyawan->id)->count() : 0;

        return view('karyawan.dashboard', compact(
            'totalKunjungan',
            'menunggu',
            'jadwalAktif',
            'totalKegiatan'
        ));
    }
}