<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\Rules\Password;

/**
 * Model User – Tài khoản người dùng hệ thống
 *
 * Có 2 vai trò:
 *   - admin: Truy cập được /admin, quản trị toàn hệ thống
 *   - user:  Chỉ xem trang công khai, không vào /admin được
 */
class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public static function passwordRules(): array
    {
        return [
            Password::min(12)->letters()->numbers(),
            static function (string $attribute, mixed $value, \Closure $fail): void {
                if (is_string($value) && strlen($value) > 72) {
                    $fail('Mật khẩu không được vượt quá 72 byte.');
                }
            },
        ];
    }

    /**
     * Các trường được phép gán hàng loạt (mass assignment).
     * Chỉ những trường này mới được lưu qua create() hoặc update().
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',       // 'admin' hoặc 'user'
        'avatar',     // Đường dẫn ảnh đại diện
        'is_active',  // true/false – khóa/mở tài khoản
    ];

    /**
     * Các trường ẩn khi trả về JSON (không lộ mật khẩu).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kiểu dữ liệu tự động ép kiểu cho các trường.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',   // Tự động hash khi lưu
            'is_active' => 'boolean',
        ];
    }

    /**
     * Kiểm tra user có thể truy cập Filament Admin Panel không.
     * Đây là phương thức bắt buộc của interface FilamentUser.
     *
     * Chỉ ADMIN và tài khoản đang hoạt động (is_active = true) mới vào được.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin' && $this->is_active;
    }

    /**
     * Helper: kiểm tra nhanh có phải admin không.
     * Dùng trong Controller: if (auth()->user()->isAdmin()) { ... }
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
