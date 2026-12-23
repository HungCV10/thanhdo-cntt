<?php

namespace App\Models;

use App\Enums\PostPublicationState;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

/**
 * Post Model
 *
 * Represents a news/blog post. Supports published/featured scopes,
 * image galleries, SEO metadata, and slug-based routing.
 */
class Post extends Model
{
    protected static function booted(): void
    {
        static::deleting(function (self $post): void {
            if (self::whereKey($post->getKey())->lockForUpdate()->value('status') !== 'archived') {
                throw ValidationException::withMessages(['data.status' => 'Chỉ có thể xóa vĩnh viễn bài đã lưu trữ.']);
            }
        });
    }

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'status',
        'is_featured',
        'view_count',
        'published_at',
        'seo_title',
        'seo_description',
        'og_image',
        'import_source_hash',
        'import_content_hash',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * Get the category this post belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the author (User) who wrote this post.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the gallery images attached to this post.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)->orderBy('sort_order');
    }

    // -------------------------------------------------------------------------
    // Query Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope to only published posts (status=published and published_at <= now).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function publicationState(): PostPublicationState
    {
        return PostPublicationState::forPost($this);
    }

    public function scopeInPublicationState(Builder $query, PostPublicationState $state): Builder
    {
        return $state->query($query);
    }

    /**
     * Scope to only featured posts.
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
