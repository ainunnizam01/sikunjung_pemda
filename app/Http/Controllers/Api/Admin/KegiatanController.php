<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Kegiatan::with('karyawan.user');
        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('karyawan.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->latest('tanggal')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (Kegiatan $item) => [
            'id' => $item->id,
            'karyawan_id' => $item->karyawan_id,
            'karyawan_nama' => $item->karyawan->user->name ?? '-',
            'karyawan_bidang' => $item->karyawan->bidang ?? '-',
            'judul' => $item->judul,
            'tanggal' => $item->tanggal?->toDateString(),
            'tanggal_label' => $item->tanggal?->translatedFormat('d M Y') ?? '-',
            'jam_mulai' => substr((string) $item->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $item->jam_selesai, 0, 5),
            'lokasi' => $item->lokasi,
            'deskripsi' => $item->deskripsi,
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
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['nullable'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kegiatan = Kegiatan::create($validated);

        return response()->json([
            'message' => 'Data kegiatan berhasil ditambahkan.',
            'data' => $kegiatan,
        ], 201);
    }

    public function show(Kegiatan $kegiatan): JsonResponse
    {
        return response()->json([
            'data' => $kegiatan->load('karyawan.user'),
        ]);
    }

    public function update(Request $request, Kegiatan $kegiatan): JsonResponse
    {
        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['nullable'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kegiatan->update($validated);

        return response()->json([
            'message' => 'Data kegiatan berhasil diperbarui.',
            'data' => $kegiatan,
        ]);
    }

    public function destroy(Kegiatan $kegiatan): JsonResponse
    {
        $kegiatan->delete();

        return response()->json([
            'message' => 'Data kegiatan berhasil dihapus.',
        ]);
    }
}