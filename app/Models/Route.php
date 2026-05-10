<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Route extends Model
{
    protected $fillable = [
        'route_number',
        'name',
        'direction',
        'description',
        'stops',
        'landmarks',
        'origin_terminal',
        'destination_terminal',
        'base_fare',
        'old_route_reference',
        'is_active',
    ];

    protected $casts = [
        'stops' => 'array',
        'landmarks' => 'array',
        'base_fare' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function destinations(): BelongsToMany
    {
        // Explicitly use the pivot table name created by the migration
        return $this->belongsToMany(Destination::class, 'route_destination')
            ->withPivot('stop_order')
            ->withTimestamps()
            ->orderByPivot('stop_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

