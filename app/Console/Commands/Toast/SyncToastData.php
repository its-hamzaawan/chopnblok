<?php

declare(strict_types=1);

namespace App\Console\Commands\Toast;

use App\Jobs\Toast\SyncToastLocation;
use App\Jobs\Toast\SyncToastMenu;
use App\Models\ToastLocation;
use Illuminate\Console\Command;

class SyncToastData extends Command
{
    protected $signature = 'toast:sync
        {--location= : Sync a single location slug}
        {--restaurants-only : Skip menu synchronization}
        {--menus-only : Skip restaurant synchronization}
        {--sync : Run immediately instead of queueing}';

    protected $description =
        'Synchronize Toast restaurant and menu data';

    public function handle(): int
    {
        if (! config('toast.enabled')) {
            $this->error('Toast integration is disabled.');

            return self::FAILURE;
        }

        $query = ToastLocation::query()
            ->where('is_active', true);

        if ($slug = $this->option('location')) {
            $query->where('slug', $slug);
        }

        $locations = $query->get();

        if ($locations->isEmpty()) {
            $this->warn('No Toast locations were found.');

            return self::SUCCESS;
        }

        foreach ($locations as $location) {
            if (! $this->option('menus-only')) {
                $this->dispatchJob(
                    new SyncToastLocation($location->id)
                );
            }

            if (! $this->option('restaurants-only')) {
                $this->dispatchJob(
                    new SyncToastMenu($location->id)
                );
            }

            $this->info(
                "Toast sync scheduled for {$location->name}."
            );
        }

        return self::SUCCESS;
    }

    private function dispatchJob(object $job): void
    {
        if ($this->option('sync')) {
            dispatch_sync($job);

            return;
        }

        dispatch($job);
    }
}