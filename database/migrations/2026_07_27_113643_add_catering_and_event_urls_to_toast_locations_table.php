<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('toast_locations', function (Blueprint $table): void {
            $table->string('catering_url')
                ->nullable()
                ->after('order_online_url');

            $table->string('event_inquiry_url')
                ->nullable()
                ->after('catering_url');
        });
    }

    public function down(): void
    {
        Schema::table('toast_locations', function (Blueprint $table): void {
            $table->dropColumn([
                'catering_url',
                'event_inquiry_url',
            ]);
        });
    }
};