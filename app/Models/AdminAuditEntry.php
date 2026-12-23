<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminAuditEntry extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id', 'actor_name', 'action', 'subject_type', 'subject_id', 'subject_label', 'details', 'created_at',
    ];

    protected $casts = ['details' => 'array', 'created_at' => 'datetime'];

    public const ACTIONS = [
        'post.created' => 'Tạo bài viết',
        'post.imported' => 'Import bài viết',
        'post.updated' => 'Chỉnh sửa bài viết',
        'post.published' => 'Xuất bản bài viết',
        'post.scheduled' => 'Lên lịch bài viết',
        'post.draft' => 'Chuyển bài về bản nháp',
        'post.archived' => 'Lưu trữ bài viết',
        'post.trashed' => 'Đưa bài vào thùng rác',
        'post.restored' => 'Khôi phục bài từ thùng rác',
        'post.version_restored' => 'Khôi phục phiên bản bài',
        'post.purged' => 'Xóa vĩnh viễn bài viết',
        'category.created' => 'Tạo chuyên mục',
        'category.updated' => 'Cập nhật chuyên mục',
        'category.deleted' => 'Xóa chuyên mục',
        'user.created' => 'Tạo tài khoản',
        'user.updated' => 'Cập nhật tài khoản',
        'user.locked' => 'Khóa tài khoản',
        'user.unlocked' => 'Mở khóa tài khoản',
        'user.role_changed' => 'Thay đổi vai trò',
        'user.password_changed' => 'Đổi mật khẩu',
        'user.deleted' => 'Xóa tài khoản',
        'user.login' => 'Admin đăng nhập',
        'user.logout' => 'Admin đăng xuất',
        'setting.created' => 'Tạo cấu hình',
        'setting.updated' => 'Cập nhật cấu hình',
        'setting.deleted' => 'Xóa cấu hình',
    ];

    public const SUBJECTS = ['post' => 'Bài viết', 'category' => 'Chuyên mục', 'user' => 'Tài khoản', 'setting' => 'Cấu hình'];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
