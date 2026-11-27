<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * Lecturer Model
 *
 * Represents a faculty lecturer/staff member. Includes profile details,
 * research specialisations, education background, and publications.
 * Has a convenience accessor that formats the display title with academic title prefix.
 */
class Lecturer extends Model
{
    protected $fillable = [
        'full_name',
        'slug',
        'title',
        'position',
        'avatar',
        'email',
        'specialization',
        'research_areas',
        'biography',
        'education',
        'publications',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * Get all student projects supervised by this lecturer.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(StudentProject::class);
    }

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only active lecturers, ordered by sort_order.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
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

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Get the formatted display title including academic title prefix.
     * Example: "TS. Nguyễn Văn A" or "Nguyễn Văn A" if no title.
     */
    public function getDisplayTitleAttribute(): string
    {
        return trim(($this->title ? $this->title . '. ' : '') . $this->full_name);
    }
}
