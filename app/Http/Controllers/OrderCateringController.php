<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\OrderDestination;
use Inertia\Inertia;
use Inertia\Response;

class OrderCateringController extends Controller
{
    public function index(): Response
    {
        $orderDestinations = OrderDestination::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(
                fn (OrderDestination $destination): array => [
                    'id' => $destination->id,
                    'title' => $destination->title,
                    'slug' => $destination->slug,
                    'description' => $destination->description,
                    'provider' => $destination->provider,
                    'external_url' => $destination->external_url,
                    'location' => $destination->location,
                    'sort_order' => $destination->sort_order,
                    'opens_in_new_tab' =>
                        (bool) $destination->opens_in_new_tab,
                ]
            )
            ->values()
            ->all();

        return Inertia::render('OrderCatering', [
            'orderDestinations' => $orderDestinations,
        ]);
    }
}