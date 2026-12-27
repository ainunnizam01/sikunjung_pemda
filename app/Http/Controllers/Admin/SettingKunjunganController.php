<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\View\View;

class SettingKunjunganController extends Controller
{
    public function index(): View
    {
        $karyawan = Karyawan::with('user')->orderBy('bidang')->get();

        return view('admin.setting-kunjungan.index', compact('karyawan'));
    }
}