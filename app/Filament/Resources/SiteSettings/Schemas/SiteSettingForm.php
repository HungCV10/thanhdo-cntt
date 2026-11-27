<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->label('Mã khóa (Key)')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('label')
                    ->label('Tên hiển thị')
                    ->required()
                    ->maxLength(255),
                Select::make('group')
                    ->label('Nhóm cấu hình')
                    ->options([
                        'general' => 'Thông tin chung',
                        'academic' => 'Đào tạo & Học thuật',
                        'contact' => 'Thông tin liên hệ',
                        'homepage' => 'Trang chủ',
                        'stats' => 'Số liệu thống kê',
                        'social' => 'Mạng xã hội',
                        'system' => 'Hệ thống',
                    ])
                    ->default('general')
                    ->required(),
                Textarea::make('value')
                    ->label('Giá trị')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
