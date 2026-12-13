<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\OrderDestination;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(): Response
    {
        $pickupDestinations = OrderDestination::query()
            ->where('is_active', true)
            ->whereIn('slug', [
                'montrose-pickup',
                'post-pickup',
            ])
            ->orderBy('sort_order')
            ->get()
            ->map(
                fn (OrderDestination $destination): array => [
                    'id' => $destination->id,
                    'title' => $destination->title,
                    'slug' => $destination->slug,
                    'description' => $destination->description,
                    'external_url' => $destination->external_url,
                    'location' => $destination->location,
                    'opens_in_new_tab' =>
                        (bool) $destination->opens_in_new_tab,
                ]
            )
            ->values()
            ->all();

        return Inertia::render('Cart', [
            'pickupDestinations' => $pickupDestinations,
        ]);
    }
}