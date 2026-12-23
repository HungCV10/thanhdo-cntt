<?php

namespace App\Services;

use App\Models\AdminAuditEntry;
use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

final class AdminAudit
{
    public function record(string $action, Model $subject, array $fields = [], array $references = [], ?User $actor = null): void
    {
        $actor ??= auth()->user();
        if (! $actor instanceof User || ! $actor->isAdmin()) {
            $actor = null;
        }
        [$type, $label] = match (true) {
            $subject instanceof Post => ['post', $subject->title],
            $subject instanceof Category => ['category', $subject->name],
            $subject instanceof User => ['user', 'Tài khoản #'.$subject->getKey()],
            $subject instanceof SiteSetting => ['setting', $subject->key],
        };

        AdminAuditEntry::create([
            'actor_id' => $actor?->id,
            'actor_name' => $actor?->name,
            'action' => $action,
            'subject_type' => $type,
            'subject_id' => $subject->getKey(),
            'subject_label' => Str::limit(strip_tags((string) $label), 180),
            'details' => ['fields' => array_values($fields), ...Arr::only($references, ['revision_id', 'restored_from_id'])],
            'created_at' => now(),
        ]);
    }

    public static function fieldLabel(string $field): string
    {
        return [
            'title' => 'Tiêu đề', 'slug' => 'Đường dẫn', 'excerpt' => 'Tóm tắt', 'content' => 'Nội dung',
            'category_id' => 'Chuyên mục', 'user_id' => 'Tác giả', 'thumbnail' => 'Ảnh đại diện',
            'status' => 'Trạng thái', 'published_at' => 'Thời điểm đăng', 'is_featured' => 'Nổi bật',
            'seo_title' => 'Tiêu đề SEO', 'seo_description' => 'Mô tả SEO', 'og_image' => 'Ảnh chia sẻ',
            'name' => 'Tên', 'email' => 'Email', 'password' => 'Mật khẩu', 'role' => 'Vai trò',
            'is_active' => 'Trạng thái tài khoản', 'avatar' => 'Ảnh tài khoản', 'description' => 'Mô tả',
            'sort_order' => 'Thứ tự', 'key' => 'Khóa cấu hình', 'value' => 'Giá trị cấu hình',
            'group' => 'Nhóm', 'type' => 'Loại', 'label' => 'Nhãn',
        ][$field] ?? $field;
    }
}
