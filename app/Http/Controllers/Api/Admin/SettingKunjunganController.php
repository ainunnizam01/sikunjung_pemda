<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SettingKunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingKunjunganController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SettingKunjungan::with('karyawan.user');
        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('hari', 'like', "%{$search}%")
                    ->orWhereHas('karyawan.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('karyawan', fn ($k) => $k->where('bidang', 'like', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->orderBy('hari')->orderBy('jam_mulai')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (SettingKunjungan $item) => [
            'id' => $item->id,
            'karyawan_id' => $item->karyawan_id,
            'karyawan_nama' => $item->karyawan->user->name ?? '-',
            'karyawan_bidang' => $item->karyawan->bidang ?? '-',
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
        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'hari' => ['required', 'string', 'max:20'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $setting = SettingKunjungan::create([
            ...$validated,
            'is_aktif' => (bool) ($validated['is_aktif'] ?? true),
        ]);

        return response()->json([
            'message' => 'Setting kunjungan berhasil ditambahkan.',
            'data' => $setting,
        ], 201);
    }

    public function show(SettingKunjungan $setting_kunjungan): JsonResponse
    {
        return response()->json([
            'data' => $setting_kunjungan->load('karyawan.user'),
        ]);
    }

    public function update(Request $request, SettingKunjungan $setting_kunjungan): JsonResponse
    {
        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'hari' => ['required', 'string', 'max:20'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $setting_kunjungan->update([
            ...$validated,
            'is_aktif' => (bool) ($validated['is_aktif'] ?? false),
        ]);

        return response()->json([
            'message' => 'Setting kunjungan berhasil diperbarui.',
            'data' => $setting_kunjungan,
        ]);
    }

    public function destroy(SettingKunjungan $setting_kunjungan): JsonResponse
    {
        $setting_kunjungan->delete();

        return response()->json([
            'message' => 'Setting kunjungan berhasil dihapus.',
        ]);
    }
}