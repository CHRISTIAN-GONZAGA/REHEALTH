<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TricycleZone extends Model
{
    protected $fillable = [
        'name',
        'coverage_description',
        'fare_min',
        'fare_max',
        'is_active',
    ];

    protected $casts = [
        'fare_min' => 'decimal:2',
        'fare_max' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'destination_tricycle_zone')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

