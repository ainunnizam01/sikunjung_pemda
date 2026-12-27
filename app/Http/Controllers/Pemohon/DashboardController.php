<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pemohon = $request->user()->pemohon;

        $totalKunjungan = $pemohon ? Kunjungan::where('pemohon_id', $pemohon->id)->count() : 0;
        $menunggu = $pemohon ? Kunjungan::where('pemohon_id', $pemohon->id)->where('status', 'menunggu')->count() : 0;
        $disetujui = $pemohon ? Kunjungan::where('pemohon_id', $pemohon->id)->where('status', 'disetujui')->count() : 0;
        $selesai = $pemohon ? Kunjungan::where('pemohon_id', $pemohon->id)->where('status', 'selesai')->count() : 0;

        return view('pemohon.dashboard', compact('totalKunjungan', 'menunggu', 'disetujui', 'selesai'));
    }
}