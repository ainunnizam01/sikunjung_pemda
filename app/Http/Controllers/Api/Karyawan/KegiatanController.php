<?php

namespace App\Http\Controllers\Api\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $karyawan = $request->user()->karyawan;
        if (! $karyawan) {
            return response()->json(['data' => [], 'meta' => ['total' => 0, 'records_total' => 0]]);
        }

        $query = Kegiatan::where('karyawan_id', $karyawan->id);
        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->latest('tanggal')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (Kegiatan $item) => [
            'id' => $item->id,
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
        $karyawan = $request->user()->karyawan;
        if (! $karyawan) {
            return response()->json(['message' => 'Profil karyawan tidak ditemukan.'], 422);
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['nullable'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kegiatan = Kegiatan::create([
            ...$validated,
            'karyawan_id' => $karyawan->id,
        ]);

        return response()->json([
            'message' => 'Kegiatan berhasil ditambahkan.',
            'data' => $kegiatan,
        ], 201);
    }

    public function show(Request $request, Kegiatan $kegiatan): JsonResponse
    {
        $this->authorizeKaryawan($request, $kegiatan);

        return response()->json(['data' => $kegiatan]);
    }

    public function update(Request $request, Kegiatan $kegiatan): JsonResponse
    {
        $this->authorizeKaryawan($request, $kegiatan);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['nullable'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kegiatan->update($validated);

        return response()->json([
            'message' => 'Kegiatan berhasil diperbarui.',
            'data' => $kegiatan,
        ]);
    }

    public function destroy(Request $request, Kegiatan $kegiatan): JsonResponse
    {
        $this->authorizeKaryawan($request, $kegiatan);
        $kegiatan->delete();

        return response()->json(['message' => 'Kegiatan berhasil dihapus.']);
    }

    private function authorizeKaryawan(Request $request, Kegiatan $kegiatan): void
    {
        $karyawanId = $request->user()->karyawan?->id;
        if ($karyawanId === null || $kegiatan->karyawan_id !== $karyawanId) {
            abort(403, 'Anda tidak memiliki akses ke kegiatan ini.');
        }
    }
}