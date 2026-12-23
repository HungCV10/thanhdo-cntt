<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

/**
 * Category Model
 *
 * Represents a news/blog category used to group posts.
 */
class Category extends Model
{
    public const SYSTEM_SLUGS = [
        'tin-tuc-su-kien',
        'nganh-khoa-hoc-du-lieu',
        'nganh-he-thong-thong-tin',
        'nghien-cuu-khoa-hoc',
        'do-an-sinh-vien-thadoer',
        'hoc-ky-doanh-nghiep-will',
        'tin-tuc-hoat-dong-khoa',
        'khoa-hoc-du-lieu-va-httt',
        'hop-tac-quoc-te',
        'thong-bao',
    ];

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    protected static function booted(): void
    {
        static::updating(function (self $category): void {
            if ($category->isDirty('slug') && in_array($category->getOriginal('slug'), self::SYSTEM_SLUGS, true)) {
                throw ValidationException::withMessages(['data.slug' => 'Không thể đổi đường dẫn của chuyên mục hệ thống.']);
            }
        });

        static::deleting(function (self $category): void {
            $fresh = self::whereKey($category->getKey())->lockForUpdate()->firstOrFail();
            if (! $fresh->canBeDeleted()) {
                throw ValidationException::withMessages(['data.slug' => 'Chỉ có thể xóa chuyên mục tùy chỉnh chưa có bài viết.']);
            }
        });
    }

    public function isSystem(): bool
    {
        return in_array($this->slug, self::SYSTEM_SLUGS, true);
    }

    public function canBeDeleted(): bool
    {
        return ! $this->isSystem()
            && (isset($this->posts_count) ? (int) $this->posts_count === 0 : ! $this->posts()->withTrashed()->exists());
    }

    /**
     * Get all posts belonging to this category.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
