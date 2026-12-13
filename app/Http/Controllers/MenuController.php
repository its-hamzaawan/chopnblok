<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ToastLocation;
use App\Services\Toast\ToastMenuService;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(
        ToastMenuService $menuService
    ): Response {
        $locations = $this->getPublicLocations();

        /** @var ToastLocation|null $selectedLocation */
        $selectedLocation = $locations->first();

        return $this->renderMenuPage(
            locations: $locations,
            selectedLocation: $selectedLocation,
            menuService: $menuService,
        );
    }

    public function location(
        ToastLocation $toastLocation,
        ToastMenuService $menuService
    ): Response {
        abort_unless(
            $toastLocation->is_active
            && ! $toastLocation->is_archived,
            404
        );

        $locations = $this->getPublicLocations();

        return $this->renderMenuPage(
            locations: $locations,
            selectedLocation: $toastLocation,
            menuService: $menuService,
        );
    }

    private function getPublicLocations(): Collection
    {
        return ToastLocation::query()
            ->publiclyVisible()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function renderMenuPage(
        Collection $locations,
        ?ToastLocation $selectedLocation,
        ToastMenuService $menuService
    ): Response {
        return Inertia::render('Menu', [
            'locations' => $locations
                ->map(
                    fn (ToastLocation $location): array =>
                        $this->formatLocation($location)
                )
                ->values()
                ->all(),

            'selectedLocation' => $selectedLocation
                ? $this->formatLocation($selectedLocation)
                : null,

            'menus' => $selectedLocation
                ? $menuService->publicMenu($selectedLocation)
                : [],
        ]);
    }

    private function formatLocation(
        ToastLocation $location
    ): array {
        return [
            'slug' => $location->slug,
            'name' => $location->name,
            'order_url' => $location->order_online_url,
        ];
    }
}