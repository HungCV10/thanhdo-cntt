<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Họ và tên')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email đăng nhập')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Mật khẩu')
                    ->password()
                    ->autocomplete('new-password')
                    ->afterStateHydrated(fn (TextInput $component) => $component->state(null))
                    ->rules(fn () => User::passwordRules())
                    ->helperText('Ít nhất 12 ký tự gồm chữ và số, tối đa 72 byte. Để trống khi sửa nếu muốn giữ mật khẩu cũ.')
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->maxLength(255),
                Select::make('role')
                    ->label('Vai trò')
                    ->options([
                        'admin' => 'Quản trị viên (Admin)',
                        'user' => 'Người dùng thường (User)',
                    ])
                    ->default('user')
                    ->required(),
                Toggle::make('is_active')
                    ->label('Kích hoạt tài khoản')
                    ->default(true),
            ]);
    }
}
