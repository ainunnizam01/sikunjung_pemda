<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Karyawan::with('user');
        $recordsTotal = (clone $query)->count();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('bidang', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $paginator = $query->orderBy('bidang')->orderBy('id', 'desc')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn (Karyawan $item) => [
            'id' => $item->id,
            'name' => $item->user->name ?? '-',
            'email' => $item->user->email ?? '-',
            'nip' => $item->nip,
            'jabatan' => $item->jabatan,
            'bidang' => $item->bidang,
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['required', 'string', 'max:30', 'unique:karyawan,nip'],
            'jabatan' => ['required', 'string', 'max:255'],
            'bidang' => ['required', 'string', 'max:255'],
        ]);

        $karyawan = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'karyawan',
            ]);

            return Karyawan::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'jabatan' => $validated['jabatan'],
                'bidang' => $validated['bidang'],
            ]);
        });

        return response()->json([
            'message' => 'Data karyawan berhasil ditambahkan.',
            'data' => $karyawan->load('user'),
        ], 201);
    }

    public function show(Karyawan $karyawan): JsonResponse
    {
        return response()->json([
            'data' => $karyawan->load('user'),
        ]);
    }

    public function update(Request $request, Karyawan $karyawan): JsonResponse
    {
        $user = $karyawan->user;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'nip' => ['required', 'string', 'max:30', Rule::unique('karyawan', 'nip')->ignore($karyawan->id)],
            'jabatan' => ['required', 'string', 'max:255'],
            'bidang' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $karyawan, $user) {
            if ($user) {
                $userData = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ];
                if (! empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }
                $user->update($userData);
            }

            $karyawan->update([
                'nip' => $validated['nip'],
                'jabatan' => $validated['jabatan'],
                'bidang' => $validated['bidang'],
            ]);
        });

        return response()->json([
            'message' => 'Data karyawan berhasil diperbarui.',
            'data' => $karyawan->fresh()->load('user'),
        ]);
    }

    public function destroy(Karyawan $karyawan): JsonResponse
    {
        DB::transaction(function () use ($karyawan) {
            $user = $karyawan->user;
            $karyawan->delete();
            $user?->delete();
        });

        return response()->json([
            'message' => 'Data karyawan berhasil dihapus.',
        ]);
    }
}