<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(): View
    {
        $karyawan = Karyawan::with('user')->orderBy('bidang')->get();

        return view('admin.kegiatan.index', compact('karyawan'));
    }
}