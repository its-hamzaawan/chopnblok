<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'toast_menu_snapshots',
            function (Blueprint $table): void {
                $table->id();

                $table->foreignId('toast_location_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->string('api_version', 10)
                    ->default('v3');

                $table->string('source_last_updated')->nullable();

                $table->json('payload');

                $table->string('payload_hash', 64);

                $table->boolean('is_current')->default(true);

                $table->timestamp('synced_at');

                $table->timestamps();

                $table->index([
                    'toast_location_id',
                    'is_current',
                ]);

                $table->unique([
                    'toast_location_id',
                    'payload_hash',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('toast_menu_snapshots');
    }
};