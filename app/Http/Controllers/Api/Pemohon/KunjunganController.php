<?php

namespace App\Http\Controllers\Api\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\SettingKunjungan;
use Carbon\Carbon;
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

        if ($error = $this->validateScheduleAndQuota($validated)) {
            return response()->json(['message' => $error], 422);
        }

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

        if ($error = $this->validateScheduleAndQuota($validated, $kunjungan->id)) {
            return response()->json(['message' => $error], 422);
        }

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

    private function validateScheduleAndQuota(array $data, ?int $ignoreId = null): ?string
    {
        $hariMap = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $tanggal = Carbon::parse($data['tanggal_kunjungan']);
        $namaHari = $hariMap[$tanggal->dayOfWeekIso] ?? '';

        $setting = SettingKunjungan::where('karyawan_id', $data['karyawan_id'])
            ->where('hari', $namaHari)
            ->where('is_aktif', true)
            ->first();

        if (! $setting) {
            return "Pejabat tujuan tidak membuka jadwal kunjungan pada hari {$namaHari}.";
        }

        $jamInput = substr((string) $data['jam_kunjungan'], 0, 5);
        $jamMulai = substr((string) $setting->jam_mulai, 0, 5);
        $jamSelesai = substr((string) $setting->jam_selesai, 0, 5);

        if ($jamInput < $jamMulai || $jamInput > $jamSelesai) {
            return "Karyawan ini hanya bisa melayani pada waktu {$jamMulai} - {$jamSelesai} WIB.";
        }

        $terpakai = Kunjungan::where('karyawan_id', $data['karyawan_id'])
            ->whereDate('tanggal_kunjungan', $tanggal->toDateString())
            ->whereIn('status', ['menunggu', 'disetujui', 'selesai'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->count();

        if ($terpakai >= $setting->kuota) {
            return "Kuota kunjungan pada hari {$namaHari}, {$tanggal->translatedFormat('d M Y')} sudah penuh ({$setting->kuota} pemohon).";
        }

        return null;
    }

    private function authorizePemohon(Request $request, Kunjungan $kunjungan): void
    {
        $pemohonId = $request->user()->pemohon?->id;
        if ($pemohonId === null || $kunjungan->pemohon_id !== $pemohonId) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan kunjungan ini.');
        }
    }
}