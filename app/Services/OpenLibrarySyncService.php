<?php

namespace App\Services;

use App\Models\Book;
use App\Models\SyncLog;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Throwable;

class OpenLibrarySyncService
{
    public function sync(string $query = 'laravel'): SyncLog
    {
        $log = SyncLog::create([
            'started_at' => now(),
            'total_fetched' => 0,
            'total_inserted' => 0,
            'total_updated' => 0,
        ]);

        $fetched = 0;
        $inserted = 0;
        $updated = 0;

        try {
            $response = Http::timeout(15)
                ->retry(3, 1000, function ($exception, $request) {
                    if ($exception instanceof RequestException && $exception->response) {
                        return $exception->response->status() === 429 || $exception->response->serverError();
                    }

                    return true;
                })
                ->get('https://openlibrary.org/search.json', [
                    'q' => $query,
                ]);

            $response->throw();

            $docs = $response->json('docs', []);
            $fetched = count($docs);
            $incomingSyncedAt = Carbon::now();

            foreach ($docs as $doc) {
                $externalId = $doc['key'] ?? null;

                if (! $externalId) {
                    continue;
                }

                $authorName = isset($doc['author_name']) && is_array($doc['author_name'])
                    ? implode(', ', $doc['author_name'])
                    : null;

                $payload = [
                    'title' => $doc['title'] ?? 'Tanpa Judul',
                    'author_name' => $authorName,
                    'first_publish_year' => $doc['first_publish_year'] ?? null,
                    'synced_at' => $incomingSyncedAt,
                ];

                $existingBook = Book::where('external_id', $externalId)->first();

                if (! $existingBook) {
                    Book::create(array_merge(['external_id' => $externalId], $payload));
                    $inserted++;
                } elseif (! $existingBook->synced_at || $incomingSyncedAt->greaterThanOrEqualTo($existingBook->synced_at)) {
                    // Aturan konflik: last-write-wins berbasis kolom synced_at
                    $existingBook->update($payload);
                    $updated++;
                }
            }

            $log->update([
                'finished_at' => now(),
                'total_fetched' => $fetched,
                'total_inserted' => $inserted,
                'total_updated' => $updated,
            ]);
        } catch (Throwable $e) {
            $log->update([
                'finished_at' => now(),
                'total_fetched' => $fetched,
                'total_inserted' => $inserted,
                'total_updated' => $updated,
                'error_message' => $e->getMessage(),
            ]);
        }

        return $log->fresh();
    }
}