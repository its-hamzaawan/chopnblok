<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toast_locations', function (Blueprint $table): void {
            $table->id();

            $table->string('slug')->unique();
            $table->uuid('restaurant_guid')->unique();

            $table->string('name');
            $table->string('location_name')->nullable();
            $table->string('location_code')->nullable();

            $table->text('description')->nullable();

            $table->string('timezone')->nullable();
            $table->string('management_group_guid')->nullable();

            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();
            $table->string('phone')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->text('website_url')->nullable();
            $table->text('order_online_url')->nullable();
            $table->text('purchase_gift_card_url')->nullable();
            $table->text('check_gift_card_url')->nullable();

            $table->boolean('online_ordering_enabled')
                ->default(false);

            $table->boolean('delivery_enabled')
                ->default(false);

            $table->boolean('is_active')->default(true);
            $table->boolean('is_archived')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->json('schedules')->nullable();
            $table->json('online_ordering')->nullable();
            $table->json('delivery')->nullable();
            $table->json('prep_times')->nullable();
            $table->json('raw_payload')->nullable();

            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_sync_error')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toast_locations');
    }
};