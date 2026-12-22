<?php

namespace App\Jobs;

use App\Services\OpenLibrarySyncService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncBooksFromOpenLibraryJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $query = 'laravel'
    ) {
    }

    public function handle(OpenLibrarySyncService $service): void
    {
        $service->sync($this->query);
    }
}