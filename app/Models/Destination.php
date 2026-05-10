<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'latitude',
        'longitude',
        'is_popular',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function routes(): BelongsToMany
    {
        // Explicitly use the pivot table name created by the migration
        return $this->belongsToMany(Route::class, 'route_destination')
            ->withPivot('stop_order')
            ->withTimestamps()
            ->orderByPivot('stop_order');
    }

    public function tricycleZones(): BelongsToMany
    {
        return $this->belongsToMany(TricycleZone::class, 'destination_tricycle_zone')
            ->withTimestamps();
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'destination_user')
            ->withPivot(['visit_count', 'last_visited_at'])
            ->withTimestamps();
    }
}

