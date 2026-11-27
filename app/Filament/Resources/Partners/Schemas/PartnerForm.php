<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Thông tin Doanh nghiệp Đối tác')
                    ->description('Quản lý mạng lưới doanh nghiệp ký kết MOU, tiếp nhận thực tập và tuyển dụng sinh viên Khoa CNTT')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên doanh nghiệp / Tập đoàn')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->label('Giới thiệu chung về doanh nghiệp')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('cooperation')
                            ->label('Nội dung hợp tác đào tạo với Khoa CNTT – ĐH Thành Đô')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('internship_info')
                            ->label('Chương trình Học kỳ doanh nghiệp & Vị trí tiếp nhận thực tập (KHDL & HTTT)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Logo & Cấu hình Hiển thị')
                    ->description('Thiết lập logo, website và thứ tự ưu tiên')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_featured')
                            ->label('Hiển thị trên Trang chủ')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Thứ tự sắp xếp')
                            ->numeric()
                            ->default(0),
                        TextInput::make('website_url')
                            ->label('Website chính thức')
                            ->url()
                            ->maxLength(255),
                        FileUpload::make('logo')
                            ->label('Logo doanh nghiệp')
                            ->image()
                            ->disk('public')
                            ->directory('partners'),
                    ]),
            ]);
    }
}
