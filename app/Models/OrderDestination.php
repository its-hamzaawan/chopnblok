<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDestination extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'provider',
        'external_url',
        'location',
        'sort_order',
        'is_active',
        'opens_in_new_tab',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'opens_in_new_tab' => 'boolean',
        ];
    }
}