<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PressArticle extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
    'headline',
    'slug',
    'source',
    'author',
    'published_at',
    'original_published_at',
    'image',
    'detail_image',
    'detail_image_alt',
    'image_alt',
    'image_caption',
    'excerpt',
    'content',
    'external_url',
    'sort_order',
    'is_published',
    ];

    protected function casts(): array
    {
        return [
               'published_at' => 'date',
        'original_published_at' => 'date',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
        ];
    }
}