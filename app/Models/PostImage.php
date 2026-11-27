<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * PostImage Model
 *
 * Represents an image belonging to a Post gallery.
 * Images are stored with an optional caption and display order.
 */
class PostImage extends Model
{
    protected $fillable = ['post_id', 'image_path', 'caption', 'sort_order'];

    /**
     * Get the parent post that owns this image.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
