<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * StudentProject Model
 *
 * Represents a student capstone / research project.
 * Stores team members, technologies used, links to demo/GitHub, etc.
 * Technologies are stored as a comma-separated string with a helper accessor
 * to convert them to an array for display purposes.
 */
class StudentProject extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'problem_statement',
        'solution',
        'technologies',
        'team_members',
        'academic_year',
        'video_url',
        'demo_url',
        'github_url',
        'is_featured',
        'is_public',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_public'   => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only publicly visible projects.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope to only featured projects.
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

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Get the technologies as a trimmed array.
     * Technologies are stored as a comma-separated string in the database.
     *
     * @return string[]
     */
    public function getTechnologiesArrayAttribute(): array
    {
        return $this->technologies
            ? array_map('trim', explode(',', $this->technologies))
            : [];
    }
}
