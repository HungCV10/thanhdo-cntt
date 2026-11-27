<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Thông tin Sự kiện & Hội thảo Học thuật')
                    ->description('Cập nhật thông tin hội thảo chuyên đề, cuộc thi học thuật hoặc sự kiện doanh nghiệp')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tên sự kiện / Hội thảo')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state)))
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Đường dẫn tĩnh (Slug)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Tóm tắt nội dung sự kiện')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Chương trình chi tiết & Diễn giả')
                            ->columnSpanFull(),
                    ]),

                Section::make('Thời gian, Địa điểm & Trạng thái')
                    ->description('Cấu hình lịch tổ chức và banner sự kiện')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->label('Trạng thái sự kiện')
                            ->options([
                                'upcoming' => 'Sắp diễn ra',
                                'ongoing' => 'Đang diễn ra',
                                'completed' => 'Đã kết thúc',
                            ])
                            ->default('upcoming')
                            ->required(),
                        DateTimePicker::make('start_datetime')
                            ->label('Thời gian bắt đầu')
                            ->required(),
                        DateTimePicker::make('end_datetime')
                            ->label('Thời gian kết thúc'),
                        TextInput::make('location')
                            ->label('Địa điểm tổ chức')
                            ->placeholder('Hội trường Hoa Hồng – ĐH Thành Đô')
                            ->maxLength(255),
                        TextInput::make('registration_url')
                            ->label('Link đăng ký tham dự (nếu có)')
                            ->url()
                            ->maxLength(255),
                        Toggle::make('is_featured')
                            ->label('Hiển thị nổi bật trên Trang chủ')
                            ->default(true),
                        FileUpload::make('thumbnail')
                            ->label('Ảnh Banner sự kiện')
                            ->image()
                            ->disk('public')
                            ->directory('events'),
                    ]),
            ]);
    }
}
