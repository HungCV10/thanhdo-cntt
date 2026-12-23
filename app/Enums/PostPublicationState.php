<?php

namespace App\Enums;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;

enum PostPublicationState: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Scheduled = 'scheduled';
    case Archived = 'archived';
    case NeedsReview = 'needs_review';

    public static function forPost(Post $post): self
    {
        return match ($post->status) {
            'draft' => self::Draft,
            'archived' => self::Archived,
            'published' => match (true) {
                $post->published_at === null => self::NeedsReview,
                $post->published_at->isFuture() => self::Scheduled,
                default => self::Published,
            },
            default => self::NeedsReview,
        };
    }

    public function query(Builder $query): Builder
    {
        return match ($this) {
            self::Draft => $query->where('status', 'draft'),
            self::Published => $query->published(),
            self::Scheduled => $query->where('status', 'published')->where('published_at', '>', now()),
            self::Archived => $query->where('status', 'archived'),
            self::NeedsReview => $query->where(fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query->where('status', 'published')->whereNull('published_at'))
                ->orWhereNotIn('status', ['draft', 'published', 'archived'])),
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Bản nháp',
            self::Published => 'Đã đăng',
            self::Scheduled => 'Hẹn giờ',
            self::Archived => 'Lưu trữ',
            self::NeedsReview => 'Cần kiểm tra',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft, self::Archived => 'gray',
            self::Published => 'success',
            self::Scheduled => 'info',
            self::NeedsReview => 'warning',
        };
    }
}
