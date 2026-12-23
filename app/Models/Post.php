<?php

namespace App\Models;

use App\Enums\PostPublicationState;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

/**
 * Post Model
 *
 * Represents a news/blog post. Supports published/featured scopes,
 * image galleries, SEO metadata, and slug-based routing.
 */
class Post extends Model
{
    use SoftDeletes {
        restore as private restoreWithEvents;
        forceDelete as private forceDeleteWithEvents;
    }

    public ?int $restoringRevisionId = null;

    protected static function booted(): void
    {
        static::deleting(function (self $post): void {
            $fresh = self::withTrashed()->whereKey($post->getKey())->lockForUpdate()->firstOrFail();
            if ($fresh->status !== 'archived' || $fresh->trashed() !== $post->isForceDeleting()) {
                throw ValidationException::withMessages(['data.status' => 'Chỉ đưa bài lưu trữ vào thùng rác hoặc xóa vĩnh viễn bài trong thùng rác.']);
            }
            $post->setRawAttributes($fresh->getAttributes(), true);
        });

        static::restoring(function (self $post): void {
            $fresh = self::onlyTrashed()->whereKey($post->getKey())->lockForUpdate()->firstOrFail();
            $post->setRawAttributes($fresh->getAttributes(), true);
            $post->status = 'draft';
            $post->published_at = null;
        });
    }

    // Lưu bài và lịch sử trong cùng giao dịch, kể cả khi gọi Eloquent trực tiếp.
    public function save(array $options = [])
    {
        return $this->getConnection()->transaction(fn () => parent::save($options));
    }

    public function delete()
    {
        return $this->getConnection()->transaction(fn () => parent::delete());
    }

    public function restore()
    {
        return $this->getConnection()->transaction(fn () => $this->restoreWithEvents());
    }

    public function forceDelete()
    {
        return $this->getConnection()->transaction(function () {
            try {
                return $this->forceDeleteWithEvents();
            } finally {
                $this->forceDeleting = false;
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

    public function revisions(): HasMany
    {
        return $this->hasMany(PostRevision::class);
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
