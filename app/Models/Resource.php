<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Resource Model
 *
 * Represents a learning/study resource available to students.
 * Resources may be file downloads or external links, categorized by type and subject.
 * Explicit table name 'resources' is set to avoid Laravel's default pluralization
 * which may conflict with reserved words on some databases.
 */
class Resource extends Model
{
    /**
     * Explicit table name to avoid any reserved-word conflicts.
     */
    protected $table = 'resources';

    protected $fillable = [
        'title',
        'description',
        'type',
        'file_path',
        'external_url',
        'subject',
        'thumbnail',
        'is_public',
        'download_count',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only publicly accessible resources.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }
}
