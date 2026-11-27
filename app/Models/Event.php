<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Event Model
 *
 * Represents a faculty/department event such as workshops, seminars,
 * or competitions. Supports upcoming scope and slug-based routing.
 */
class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'thumbnail',
        'location',
        'start_datetime',
        'end_datetime',
        'status',
        'registration_url',
        'is_featured',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime'   => 'datetime',
        'is_featured'    => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only upcoming events, ordered by start date ascending.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'upcoming')
                     ->orderBy('start_datetime');
    }

    // -------------------------------------------------------------------------
    // Route Model Binding
    // -------------------------------------------------------------------------

    /**
     * Use slug as the route key instead of the primary key.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
