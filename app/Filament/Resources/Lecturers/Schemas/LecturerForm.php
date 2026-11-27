<?php

namespace App\Filament\Resources\Lecturers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LecturerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Họ và tên')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Select::make('title')
                    ->label('Học hàm / Học vị')
                    ->options([
                        'GS.TS' => 'GS.TS',
                        'PGS.TS' => 'PGS.TS',
                        'TS' => 'Tiến sĩ (TS)',
                        'ThS' => 'Thạc sĩ (ThS)',
                        'KS' => 'Kỹ sư (KS)',
                        'CN' => 'Cử nhân (CN)',
                    ]),
                TextInput::make('position')
                    ->label('Chức vụ')
                    ->placeholder('Trưởng khoa, Trưởng bộ môn, Giảng viên...')
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->label('Thứ tự hiển thị')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Đang công tác (Hiển thị)')
                    ->default(true),
                FileUpload::make('avatar')
                    ->label('Ảnh đại diện')
                    ->image()
                    ->disk('public')
                    ->directory('lecturers')
                    ->columnSpanFull(),
                TextInput::make('specialization')
                    ->label('Chuyên môn giảng dạy')
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('research_areas')
                    ->label('Hướng nghiên cứu (cách nhau bằng dấu phẩy)')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('biography')
                    ->label('Tiểu sử học thuật')
                    ->rows(4)
                    ->columnSpanFull(),
                Textarea::make('education')
                    ->label('Quá trình đào tạo')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('publications')
                    ->label('Công trình nghiên cứu tiêu biểu')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
