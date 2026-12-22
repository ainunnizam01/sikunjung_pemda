<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SyncLog;
use App\Services\OpenLibrarySyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function sync(Request $request, OpenLibrarySyncService $service): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = $validated['q'] ?? 'laravel';
        $log = $service->sync($query);

        $status = $log->error_message ? 500 : 200;

        return response()->json([
            'message' => $log->error_message
                ? 'Sinkronisasi gagal.'
                : 'Sinkronisasi berhasil dijalankan.',
            'data' => $log,
        ], $status);
    }

    public function logs(): JsonResponse
    {
        $logs = SyncLog::query()->latest('started_at')->get();

        return response()->json([
            'message' => 'Riwayat sinkronisasi berhasil diambil.',
            'data' => $logs,
        ], 200);
    }
}