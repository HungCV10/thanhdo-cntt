<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Partner Model
 *
 * Represents an enterprise/industry partner of the IT department.
 * Stores cooperation details and internship information.
 * Featured partners are highlighted on the homepage.
 */
class Partner extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'logo',
        'description',
        'website_url',
        'cooperation',
        'internship_info',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only featured partners.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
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
