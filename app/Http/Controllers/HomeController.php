<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\SettingKunjungan;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $totalKaryawan = Karyawan::count();
        $jadwalAktif = SettingKunjungan::where('is_aktif', true)->count();

        return view('home', compact('totalKaryawan', 'jadwalAktif'));
    }

    public function jadwalKunjungan(): View
    {
        $jadwal = SettingKunjungan::with('karyawan.user')
            ->where('is_aktif', true)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('public.jadwal-kunjungan', compact('jadwal'));
    }

    public function strukturKaryawan(): View
    {
        $karyawan = Karyawan::with('user')
            ->orderBy('bidang')
            ->orderBy('jabatan')
            ->get();

        return view('public.struktur-karyawan', compact('karyawan'));
    }
}