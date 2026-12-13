<?php

declare(strict_types=1);

namespace App\Jobs\Toast;

use App\Models\ToastLocation;
use App\Services\Toast\ToastMenuService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncToastMenu implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 300;

    public array $backoff = [30, 120, 300];

    public function __construct(
        public readonly int $locationId
    ) {
        $this->onQueue('integrations');
    }

    public function handle(
        ToastMenuService $service
    ): void {
        $location = ToastLocation::query()
            ->findOrFail($this->locationId);

        $service->sync($location);
    }
}