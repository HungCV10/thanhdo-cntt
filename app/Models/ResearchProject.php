<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * ResearchProject Model
 *
 * Represents a faculty research project or publication.
 * Supports type classification (e.g. paper, project, conference),
 * DOI linking, and featured highlighting on the homepage.
 */
class ResearchProject extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'content',
        'thumbnail',
        'authors',
        'year',
        'publication',
        'doi_url',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only featured research projects.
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
