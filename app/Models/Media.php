<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Media Model
 *
 * Represents an uploaded media file managed via the admin media library.
 * Provides a computed URL accessor so views can call $media->url directly
 * without coupling to storage paths.
 */
class Media extends Model
{
    protected $fillable = [
        'filename',
        'original_name',
        'path',
        'mime_type',
        'size',
        'alt_text',
        'uploaded_by',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * Get the user who uploaded this media file.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Get the publicly accessible URL for this media file.
     * Resolves to the application storage path.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
