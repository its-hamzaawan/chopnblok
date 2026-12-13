<?php

declare(strict_types=1);

namespace App\Services\Toast;

use App\Models\ToastLocation;
use App\Models\ToastMenuSnapshot;
use Illuminate\Support\Facades\DB;
use JsonException;

class ToastMenuService
{
    public function __construct(
        private readonly ToastClient $client
    ) {
    }

    /**
     * @throws JsonException
     */
    public function sync(
        ToastLocation $location
    ): ToastMenuSnapshot {
        $version = config('toast.menus_version', 'v3');

        if (! in_array($version, ['v2', 'v3'], true)) {
            $version = 'v3';
        }

        $payload = $this->client->get(
            path: "/menus/{$version}/menus",
            restaurantGuid: $location->restaurant_guid,
        );

        $encodedPayload = json_encode(
            $payload,
            JSON_THROW_ON_ERROR
        );

        $hash = hash('sha256', $encodedPayload);

        return DB::transaction(
            function () use (
                $location,
                $version,
                $payload,
                $hash
            ): ToastMenuSnapshot {
                $existing = ToastMenuSnapshot::query()
                    ->where(
                        'toast_location_id',
                        $location->id
                    )
                    ->where('payload_hash', $hash)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'is_current' => true,
                        'synced_at' => now(),
                    ]);

                    ToastMenuSnapshot::query()
                        ->where(
                            'toast_location_id',
                            $location->id
                        )
                        ->whereKeyNot($existing->id)
                        ->update(['is_current' => false]);

                    return $existing->refresh();
                }

                ToastMenuSnapshot::query()
                    ->where(
                        'toast_location_id',
                        $location->id
                    )
                    ->update(['is_current' => false]);

                return ToastMenuSnapshot::query()->create([
                    'toast_location_id' => $location->id,
                    'api_version' => $version,
                    'source_last_updated' => data_get(
                        $payload,
                        'lastUpdated'
                    ),
                    'payload' => $payload,
                    'payload_hash' => $hash,
                    'is_current' => true,
                    'synced_at' => now(),
                ]);
            }
        );
    }

    public function publicMenu(
        ToastLocation $location
    ): array {
        $snapshot = $location
            ->currentMenuSnapshot()
            ->first();

        if (! $snapshot) {
            return [];
        }

        return collect(
            data_get($snapshot->payload, 'menus', [])
        )
            ->filter(
                fn (array $menu): bool =>
                    filled(data_get($menu, 'name'))
            )
            ->map(
                fn (array $menu): array => [
                    'guid' => data_get($menu, 'guid'),
                    'name' => data_get($menu, 'name'),
                    'description' => data_get(
                        $menu,
                        'description'
                    ),
                    'image' => $this->resolveImage($menu),
                    'availability' => data_get(
                        $menu,
                        'availability'
                    ),
                    'groups' => $this->mapGroups(
                        data_get(
                            $menu,
                            'menuGroups',
                            []
                        )
                    ),
                ]
            )
            ->values()
            ->all();
    }

    private function mapGroups(array $groups): array
    {
        return collect($groups)
            ->map(
                fn (array $group): array => [
                    'guid' => data_get($group, 'guid'),
                    'name' => data_get($group, 'name'),
                    'description' => data_get(
                        $group,
                        'description'
                    ),
                    'image' => $this->resolveImage($group),
                    'items' => $this->mapItems(
                        data_get(
                            $group,
                            'menuItems',
                            []
                        )
                    ),
                    'groups' => $this->mapGroups(
                        data_get(
                            $group,
                            'menuGroups',
                            []
                        )
                    ),
                ]
            )
            ->filter(
                fn (array $group): bool =>
                    filled($group['name'])
            )
            ->values()
            ->all();
    }

    private function mapItems(array $items): array
    {
        return collect($items)
            ->map(
                fn (array $item): array => [
                    'guid' => data_get($item, 'guid'),
                    'name' => data_get($item, 'name'),
                    'description' => data_get(
                        $item,
                        'description'
                    ),
                    'price' => data_get($item, 'price'),
                    'pricing_strategy' => data_get(
                        $item,
                        'pricingStrategy'
                    ),
                    'image' => $this->resolveImage($item),
                    'availability' => data_get(
                        $item,
                        'availability'
                    ),
                    'modifier_groups' => data_get(
                        $item,
                        'modifierGroupReferences',
                        []
                    ),
                ]
            )
            ->filter(
                fn (array $item): bool =>
                    filled($item['name'])
            )
            ->values()
            ->all();
    }

    private function resolveImage(array $entity): ?string
    {
        return data_get($entity, 'highResImage')
            ?: data_get($entity, 'image')
            ?: data_get($entity, 'image.url');
    }
}