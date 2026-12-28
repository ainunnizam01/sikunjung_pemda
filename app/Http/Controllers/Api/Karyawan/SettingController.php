<?php

namespace App\Http\Controllers\Api\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\SettingKunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $karyawan = $request->user()->karyawan;
        if (! $karyawan) {
            return response()->json(['data' => [], 'meta' => ['total' => 0, 'records_total' => 0]]);
        }

        $query = SettingKunjungan::where('karyawan_id', $karyawan->id);
        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where('hari', 'like', "%{$search}%");
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->orderBy('hari')->orderBy('jam_mulai')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (SettingKunjungan $item) => [
            'id' => $item->id,
            'hari' => $item->hari,
            'jam_mulai' => substr((string) $item->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $item->jam_selesai, 0, 5),
            'kuota' => $item->kuota,
            'is_aktif' => (bool) $item->is_aktif,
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
        $karyawan = $request->user()->karyawan;
        if (! $karyawan) {
            return response()->json(['message' => 'Profil karyawan tidak ditemukan.'], 422);
        }

        $validated = $request->validate([
            'hari' => ['required', 'string', 'max:20'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $setting = SettingKunjungan::create([
            ...$validated,
            'karyawan_id' => $karyawan->id,
            'is_aktif' => (bool) ($validated['is_aktif'] ?? true),
        ]);

        return response()->json([
            'message' => 'Jadwal kunjungan berhasil ditambahkan.',
            'data' => $setting,
        ], 201);
    }

    public function show(Request $request, SettingKunjungan $setting): JsonResponse
    {
        $this->authorizeKaryawan($request, $setting);

        return response()->json(['data' => $setting]);
    }

    public function update(Request $request, SettingKunjungan $setting): JsonResponse
    {
        $this->authorizeKaryawan($request, $setting);

        $validated = $request->validate([
            'hari' => ['required', 'string', 'max:20'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $setting->update([
            ...$validated,
            'is_aktif' => (bool) ($validated['is_aktif'] ?? false),
        ]);

        return response()->json([
            'message' => 'Jadwal kunjungan berhasil diperbarui.',
            'data' => $setting,
        ]);
    }

    public function destroy(Request $request, SettingKunjungan $setting): JsonResponse
    {
        $this->authorizeKaryawan($request, $setting);
        $setting->delete();

        return response()->json(['message' => 'Jadwal kunjungan berhasil dihapus.']);
    }

    private function authorizeKaryawan(Request $request, SettingKunjungan $setting): void
    {
        $karyawanId = $request->user()->karyawan?->id;
        if ($karyawanId === null || $setting->karyawan_id !== $karyawanId) {
            abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
        }
    }
}