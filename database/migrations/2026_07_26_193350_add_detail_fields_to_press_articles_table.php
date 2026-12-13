<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('press_articles', function (Blueprint $table) {
            $table->text('headline')->nullable()->after('title');
            $table->string('author')->nullable()->after('source');

            $table
                ->date('original_published_at')
                ->nullable()
                ->after('published_at');

            $table->string('detail_image')->nullable()->after('image');
            $table
                ->string('detail_image_alt')
                ->nullable()
                ->after('detail_image');

            $table->text('image_caption')->nullable()->after('image_alt');
        });
    }

    public function down(): void
    {
        Schema::table('press_articles', function (Blueprint $table) {
            $table->dropColumn([
                'headline',
                'author',
                'original_published_at',
                'detail_image',
                'detail_image_alt',
                'image_caption',
            ]);
        });
    }
};