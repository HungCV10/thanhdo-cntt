<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

final class CreateInitialAdmin extends Command
{
    protected $signature = 'tdu:create-admin';

    protected $description = 'Tạo quản trị viên đầu tiên khi chưa có admin hoạt động';

    public function handle(): int
    {
        if (User::where('role', 'admin')->where('is_active', true)->exists()) {
            $this->error('Đã có quản trị viên hoạt động. Hãy dùng trang Tài khoản trong CMS.');

            return self::FAILURE;
        }

        if (! $this->input->isInteractive()) {
            $this->error('Cần terminal tương tác để nhập mật khẩu ẩn.');

            return self::FAILURE;
        }

        $data = [
            'name' => $this->ask('Họ tên'),
            'email' => $this->ask('Email'),
            'password' => $this->secret('Mật khẩu (ít nhất 12 ký tự, có chữ và số)', false),
            'password_confirmation' => $this->secret('Nhập lại mật khẩu', false),
        ];
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', ...User::passwordRules()],
        ]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        DB::transaction(fn () => User::create([...$validator->validated(), 'role' => 'admin', 'is_active' => true]));
        $this->info('Đã tạo quản trị viên.');

        return self::SUCCESS;
    }
}
