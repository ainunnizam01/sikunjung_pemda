<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Kunjungan::with(['pemohon.user', 'karyawan.user']);
        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('keperluan', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('pemohon.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('pemohon', fn ($p) => $p->where('instansi', 'like', "%{$search}%"))
                    ->orWhereHas('karyawan.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->latest('tanggal_kunjungan')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (Kunjungan $item) => [
            'id' => $item->id,
            'pemohon_nama' => $item->pemohon->user->name ?? '-',
            'pemohon_instansi' => $item->pemohon->instansi ?? '-',
            'karyawan_nama' => $item->karyawan->user->name ?? '-',
            'karyawan_bidang' => $item->karyawan->bidang ?? '-',
            'tanggal_label' => $item->tanggal_kunjungan?->translatedFormat('d M Y') ?? '-',
            'jam_kunjungan' => substr((string) $item->jam_kunjungan, 0, 5),
            'keperluan' => $item->keperluan,
            'catatan' => $item->catatan,
            'status' => $item->status,
        ]);

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'records_total' => $recordsTotal,
            ],
        ]);
    }

    public function show(Kunjungan $kunjungan): JsonResponse
    {
        return response()->json([
            'data' => $kunjungan->load(['pemohon.user', 'karyawan.user']),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'ditolak', 'selesai'])],
            'catatan' => ['nullable', 'string'],
        ]);

        $kunjungan->update($validated);

        return response()->json([
            'message' => 'Status kunjungan berhasil diperbarui.',
            'data' => $kunjungan,
        ]);
    }

    public function destroy(Kunjungan $kunjungan): JsonResponse
    {
        $kunjungan->delete();

        return response()->json([
            'message' => 'Data kunjungan berhasil dihapus.',
        ]);
    }
}