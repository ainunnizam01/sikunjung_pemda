<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(): View
    {
        return view('karyawan.kegiatan.index');
    }
}