<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoriController extends Controller
{
    public function index(Request $request): View
    {
        $pemohon = $request->user()->pemohon;

        $histori = $pemohon
            ? Kunjungan::with('karyawan.user')
                ->where('pemohon_id', $pemohon->id)
                ->latest('tanggal_kunjungan')
                ->get()
            : collect();

        return view('pemohon.histori.index', compact('histori'));
    }
}