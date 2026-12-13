<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ToastLocation;
use Illuminate\Database\Seeder;

class ToastLocationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('toast.locations', []) as $slug => $data) {
            $restaurantGuid = $data['restaurant_guid'] ?? null;

            if (blank($restaurantGuid)) {
                $this->command?->warn(
                    "Skipping Toast location [{$slug}]: GUID missing."
                );

                continue;
            }

            ToastLocation::query()->updateOrCreate(
                [
                    'slug' => $slug,
                ],
                [
                    'restaurant_guid' => $restaurantGuid,
                    'name' => $data['name'],
                    'sort_order' => $data['sort_order'] ?? 0,
                    'is_active' => true,
                ]
            );
        }
    }
}