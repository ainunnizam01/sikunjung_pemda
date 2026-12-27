<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\SettingKunjungan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $karyawan = $request->user()->karyawan;

        $setting = $karyawan
            ? SettingKunjungan::where('karyawan_id', $karyawan->id)->orderBy('hari')->get()
            : collect();

        return view('karyawan.setting.index', compact('setting'));
    }
}