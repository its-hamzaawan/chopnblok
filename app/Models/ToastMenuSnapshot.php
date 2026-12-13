<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToastMenuSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'toast_location_id',
        'api_version',
        'source_last_updated',
        'payload',
        'payload_hash',
        'is_current',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'is_current' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(ToastLocation::class);
    }
}