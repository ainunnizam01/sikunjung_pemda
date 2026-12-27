<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(): View
    {
        $karyawan = Karyawan::with('user')->orderBy('bidang')->get();

        return view('pemohon.kunjungan.index', compact('karyawan'));
    }
}