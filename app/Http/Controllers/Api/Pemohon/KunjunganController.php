<?php

namespace App\Http\Controllers\Api\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pemohon = $request->user()->pemohon;
        if (! $pemohon) {
            return response()->json(['data' => [], 'meta' => ['total' => 0, 'records_total' => 0]]);
        }

        $query = Kunjungan::with('karyawan.user')
            ->where('pemohon_id', $pemohon->id);

        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('keperluan', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('karyawan.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->latest('tanggal_kunjungan')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (Kunjungan $item) => [
            'id' => $item->id,
            'karyawan_id' => $item->karyawan_id,
            'karyawan_nama' => $item->karyawan->user->name ?? '-',
            'karyawan_bidang' => $item->karyawan->bidang ?? '-',
            'tanggal_kunjungan' => $item->tanggal_kunjungan?->toDateString(),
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

    public function store(Request $request): JsonResponse
    {
        $pemohon = $request->user()->pemohon;
        if (! $pemohon) {
            return response()->json(['message' => 'Profil pemohon tidak ditemukan.'], 422);
        }

        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jam_kunjungan' => ['required'],
            'keperluan' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        $kunjungan = Kunjungan::create([
            ...$validated,
            'pemohon_id' => $pemohon->id,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'message' => 'Pengajuan kunjungan berhasil dikirim.',
            'data' => $kunjungan,
        ], 201);
    }

    public function show(Request $request, Kunjungan $kunjungan): JsonResponse
    {
        $this->authorizePemohon($request, $kunjungan);

        return response()->json(['data' => $kunjungan->load('karyawan.user')]);
    }

    public function update(Request $request, Kunjungan $kunjungan): JsonResponse
    {
        $this->authorizePemohon($request, $kunjungan);

        if ($kunjungan->status !== 'menunggu') {
            return response()->json(['message' => 'Hanya pengajuan berstatus menunggu yang dapat diubah.'], 422);
        }

        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jam_kunjungan' => ['required'],
            'keperluan' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        $kunjungan->update($validated);

        return response()->json([
            'message' => 'Pengajuan kunjungan berhasil diperbarui.',
            'data' => $kunjungan,
        ]);
    }

    public function destroy(Request $request, Kunjungan $kunjungan): JsonResponse
    {
        $this->authorizePemohon($request, $kunjungan);

        if ($kunjungan->status !== 'menunggu') {
            return response()->json(['message' => 'Hanya pengajuan berstatus menunggu yang dapat dihapus.'], 422);
        }

        $kunjungan->delete();

        return response()->json(['message' => 'Pengajuan kunjungan berhasil dihapus.']);
    }

    private function authorizePemohon(Request $request, Kunjungan $kunjungan): void
    {
        $pemohonId = $request->user()->pemohon?->id;
        if ($pemohonId === null || $kunjungan->pemohon_id !== $pemohonId) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan kunjungan ini.');
        }
    }
}