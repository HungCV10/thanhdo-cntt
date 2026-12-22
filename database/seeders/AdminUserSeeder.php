<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! User::where('role', 'admin')->where('is_active', true)->exists()) {
            throw new RuntimeException('Hãy chạy php artisan tdu:create-admin trước khi khởi tạo dữ liệu mẫu.');
        }
    }
}
