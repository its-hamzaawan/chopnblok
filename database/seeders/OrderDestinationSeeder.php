<?php

namespace Database\Seeders;

use App\Models\OrderDestination;
use Illuminate\Database\Seeder;

class OrderDestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
          [
    'title' => 'Montrose Pickup',
    'slug' => 'montrose-pickup',
    'description' => 'Order pickup from our Montrose location.',
    'provider' => 'toast',
    'external_url' => 'https://order.toasttab.com/online/chopnblok-montrose-507-westheimer-rd',
    'location' => 'Montrose',
    'sort_order' => 1,
    'is_active' => true,
    'opens_in_new_tab' => true,
],
[
    'title' => 'Post Pickup',
    'slug' => 'post-pickup',
    'description' => 'Order pickup from The Post location.',
    'provider' => 'toast',
    'external_url' => 'https://order.toasttab.com/online/chopnblok-401-franklin-st',
    'location' => 'The Post',
    'sort_order' => 2,
    'is_active' => true,
    'opens_in_new_tab' => true,
],
            [
    'title' => 'Catering Inquiry',
    'slug' => 'catering-inquiry',
    'description' => 'Submit a catering inquiry.',
    'provider' => 'toast',
    'external_url' => 'https://www.toasttab.com/invoice/lead?ot=f9c3e266-a789-45af-ab95-9555eef851d5&rx=0510fc60-6a1e-4a46-92b4-22de989af385',
    'location' => null,
    'sort_order' => 3,
    'is_active' => true,
    'opens_in_new_tab' => true,
],
[
    'title' => 'Event Inquiry',
    'slug' => 'event-inquiry',
    'description' => 'Submit an event inquiry.',
    'provider' => 'toast',
    'external_url' => 'https://www.toasttab.com/invoice/lead?ot=da4634fe-b34c-4791-9b14-b653d8baa9f8&rx=6a32c457-5967-4a0a-8359-7644fb7a8263',
    'location' => null,
    'sort_order' => 4,
    'is_active' => true,
    'opens_in_new_tab' => true,
],
        ];

        foreach ($destinations as $destination) {
            OrderDestination::updateOrCreate(
                ['slug' => $destination['slug']],
                $destination,
            );
        }
    }
}