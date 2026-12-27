<?php

namespace App\Http\Controllers\Api\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $karyawan = $request->user()->karyawan;
        if (! $karyawan) {
            return response()->json(['data' => [], 'meta' => ['total' => 0, 'records_total' => 0]]);
        }

        $query = Kunjungan::with('pemohon.user')
            ->where('karyawan_id', $karyawan->id);

        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('keperluan', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('pemohon.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('pemohon', fn ($p) => $p->where('instansi', 'like', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->latest('tanggal_kunjungan')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (Kunjungan $item) => [
            'id' => $item->id,
            'pemohon_nama' => $item->pemohon->user->name ?? '-',
            'pemohon_instansi' => $item->pemohon->instansi ?? '-',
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

    public function show(Request $request, Kunjungan $kunjungan): JsonResponse
    {
        $this->authorizeKaryawan($request, $kunjungan);

        return response()->json([
            'data' => $kunjungan->load('pemohon.user'),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan): JsonResponse
    {
        $this->authorizeKaryawan($request, $kunjungan);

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

    private function authorizeKaryawan(Request $request, Kunjungan $kunjungan): void
    {
        $karyawanId = $request->user()->karyawan?->id;
        if ($karyawanId === null || $kunjungan->karyawan_id !== $karyawanId) {
            abort(403, 'Anda tidak memiliki akses ke kunjungan ini.');
        }
    }
}