<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * AdminUserSeeder – Tạo tài khoản ADMIN đầu tiên
 *
 * Chạy lệnh: php artisan db:seed --class=AdminUserSeeder
 *
 * ⚠️  QUAN TRỌNG: Đổi email và mật khẩu trước khi triển khai production!
 *     Không để thông tin đăng nhập mặc định trên server thật.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Dùng updateOrCreate để tránh tạo trùng khi chạy seeder nhiều lần
        User::updateOrCreate(
            ['email' => 'admin@thanhdo.edu.vn'],  // Điều kiện tìm kiếm
            [
                'name'      => 'Quản trị viên',
                'email'     => 'admin@thanhdo.edu.vn',
                'password'  => Hash::make('Admin@12345'),  // ⚠️ Đổi mật khẩu này!
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Tài khoản ADMIN đã được tạo thành công!');
        $this->command->info('   Email:    admin@thanhdo.edu.vn');
        $this->command->info('   Mật khẩu: Admin@12345');
        $this->command->warn('   ⚠️  Hãy đổi mật khẩu ngay sau khi đăng nhập lần đầu!');
    }
}
