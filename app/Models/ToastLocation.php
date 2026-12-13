<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ToastLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'restaurant_guid',
        'name',
        'location_name',
        'location_code',
        'description',
        'timezone',
        'management_group_guid',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'phone',
        'latitude',
        'longitude',
        'website_url',
        'order_online_url',
        'catering_url',
         'event_inquiry_url',
        'purchase_gift_card_url',
        'check_gift_card_url',
        'online_ordering_enabled',
        'delivery_enabled',
        'is_active',
        'is_archived',
        'sort_order',
        'schedules',
        'online_ordering',
        'delivery',
        'prep_times',
        'raw_payload',
        'last_synced_at',
        'last_sync_error',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'online_ordering_enabled' => 'boolean',
            'delivery_enabled' => 'boolean',
            'is_active' => 'boolean',
            'is_archived' => 'boolean',
            'schedules' => 'array',
            'online_ordering' => 'array',
            'delivery' => 'array',
            'prep_times' => 'array',
            'raw_payload' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function menuSnapshots(): HasMany
    {
        return $this->hasMany(ToastMenuSnapshot::class);
    }

    public function currentMenuSnapshot(): HasOne
    {
        return $this->hasOne(ToastMenuSnapshot::class)
            ->where('is_current', true)
            ->latestOfMany('synced_at');
    }

    public function scopePubliclyVisible(
        Builder $query
    ): Builder {
        return $query
            ->where('is_active', true)
            ->where('is_archived', false);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->location_name
            ?: $this->name;
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->state,
            $this->postal_code,
        ])->filter()->implode(', ');
    }

    public function getRouteKeyName(): string
{
    return 'slug';
}
}