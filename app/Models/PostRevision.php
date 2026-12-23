<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostRevision extends Model
{
    public $timestamps = false;

    public const FIELDS = [
        'category_id', 'user_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail',
        'status', 'is_featured', 'published_at', 'seo_title', 'seo_description', 'og_image',
    ];

    protected $fillable = [
        'post_id', 'actor_id', 'actor_name', 'event', 'snapshot', 'changed_fields', 'restored_from_id', 'created_at',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'changed_fields' => 'array',
        'created_at' => 'datetime',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class)->withTrashed();
    }

    public function eventLabel(): string
    {
        return [
            'baseline' => 'Bản gốc lúc bắt đầu theo dõi',
            'created' => 'Tạo bài',
            'imported' => 'Import tài liệu',
            'updated' => 'Chỉnh sửa',
            'published' => 'Xuất bản',
            'scheduled' => 'Lên lịch',
            'draft' => 'Chuyển về bản nháp',
            'archived' => 'Lưu trữ',
            'trashed' => 'Đưa vào thùng rác',
            'restored' => 'Khôi phục từ thùng rác',
            'version_restored' => 'Khôi phục phiên bản',
        ][$this->event] ?? $this->event;
    }
}
