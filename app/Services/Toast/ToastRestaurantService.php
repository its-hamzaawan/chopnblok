<?php

declare(strict_types=1);

namespace App\Services\Toast;

use App\Models\ToastLocation;
use Illuminate\Support\Facades\DB;
use Throwable;

class ToastRestaurantService
{
    public function __construct(
        private readonly ToastClient $client
    ) {
    }

    public function sync(ToastLocation $location): ToastLocation
    {
        try {
            $payload = $this->client->get(
                path: "/restaurants/v1/restaurants/{$location->restaurant_guid}",
                restaurantGuid: $location->restaurant_guid,
                query: [
                    'includeArchived' => false,
                ],
            );

            return DB::transaction(
                function () use (
                    $location,
                    $payload
                ): ToastLocation {
                    $location->update([
                        'name' => data_get(
                            $payload,
                            'general.name',
                            $location->name
                        ),

                        'location_name' => data_get(
                            $payload,
                            'general.locationName'
                        ),

                        'location_code' => data_get(
                            $payload,
                            'general.locationCode'
                        ),

                        'description' => data_get(
                            $payload,
                            'general.description'
                        ),

                        'timezone' => data_get(
                            $payload,
                            'general.timeZone'
                        ),

                        'management_group_guid' => data_get(
                            $payload,
                            'general.managementGroupGuid'
                        ),

                        'is_archived' => (bool) data_get(
                            $payload,
                            'general.archived',
                            false
                        ),

                        'address_line_1' => data_get(
                            $payload,
                            'location.address1'
                        ),

                        'address_line_2' => data_get(
                            $payload,
                            'location.address2'
                        ),

                        'city' => data_get(
                            $payload,
                            'location.city'
                        ),

                        'state' => data_get(
                            $payload,
                            'location.administrativeArea'
                        ) ?: data_get(
                            $payload,
                            'location.stateCode'
                        ),

                        'postal_code' => data_get(
                            $payload,
                            'location.zipCode'
                        ),

                        'country' => data_get(
                            $payload,
                            'location.country'
                        ),

                        'phone' => data_get(
                            $payload,
                            'location.phone'
                        ),

                        'latitude' => data_get(
                            $payload,
                            'location.latitude'
                        ),

                        'longitude' => data_get(
                            $payload,
                            'location.longitude'
                        ),

                        'website_url' => data_get(
                            $payload,
                            'urls.website'
                        ),

                        'order_online_url' => data_get(
                            $payload,
                            'urls.orderOnline'
                        ),

                        'purchase_gift_card_url' =>
                            data_get(
                                $payload,
                                'urls.purchaseGiftCard'
                            ),

                        'check_gift_card_url' => data_get(
                            $payload,
                            'urls.checkGiftCard'
                        ),

                        'online_ordering_enabled' =>
                            (bool) data_get(
                                $payload,
                                'onlineOrdering.enabled',
                                false
                            ),

                        'delivery_enabled' =>
                            (bool) data_get(
                                $payload,
                                'delivery.enabled',
                                false
                            ),

                        'schedules' => data_get(
                            $payload,
                            'schedules'
                        ),

                        'online_ordering' => data_get(
                            $payload,
                            'onlineOrdering'
                        ),

                        'delivery' => data_get(
                            $payload,
                            'delivery'
                        ),

                        'prep_times' => data_get(
                            $payload,
                            'prepTimes'
                        ),

                        'raw_payload' => $payload,
                        'last_synced_at' => now(),
                        'last_sync_error' => null,
                    ]);

                    return $location->refresh();
                }
            );
        } catch (Throwable $exception) {
            $location->forceFill([
                'last_sync_error' => $exception->getMessage(),
            ])->save();

            throw $exception;
        }
    }
}