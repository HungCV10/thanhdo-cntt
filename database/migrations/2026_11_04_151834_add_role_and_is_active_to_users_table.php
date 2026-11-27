<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Thêm cột role và is_active vào bảng users
 *
 * role:      'admin' | 'user' – phân quyền đơn giản 2 vai trò
 * avatar:    Đường dẫn ảnh đại diện (nullable)
 * is_active: Khóa/mở tài khoản – true = hoạt động, false = bị khóa
 */
return new class extends Migration
{
    /**
     * Chạy migration (thêm cột mới vào bảng users).
     * Lệnh: php artisan migrate
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Thêm sau cột 'password'
            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
            $table->string('avatar')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('avatar');
        });
    }

    /**
     * Rollback migration (xóa cột đã thêm).
     * Lệnh: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'avatar', 'is_active']);
        });
    }
};
