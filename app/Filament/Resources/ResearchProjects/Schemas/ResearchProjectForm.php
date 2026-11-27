<?php

namespace App\Filament\Resources\ResearchProjects\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ResearchProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Nội dung Đề tài NCKH & Công bố Khoa học')
                    ->description('Quản lý đề tài nghiên cứu khoa học các cấp và bài báo công bố thuộc lĩnh vực Khoa học Dữ liệu & Hệ thống Thông tin')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tên đề tài / Công trình nghiên cứu')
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
                        TextInput::make('authors')
                            ->label('Nhóm tác giả / Chủ nhiệm đề tài')
                            ->placeholder('TS. Nguyễn Văn A, ThS. Lê Thị B...')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Tóm tắt công trình (Abstract)')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung chi tiết & Kết quả ứng dụng')
                            ->columnSpanFull(),
                    ]),

                Section::make('Thông tin Công bố & Nghiệm thu')
                    ->description('Phân loại công trình, năm công bố và liên kết DOI')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('type')
                            ->label('Phân loại công trình')
                            ->options([
                                'research' => 'Đề tài Nghiên cứu khoa học',
                                'paper' => 'Bài báo Khoa học (Tạp chí / Hội nghị)',
                            ])
                            ->default('research')
                            ->required(),
                        TextInput::make('year')
                            ->label('Năm công bố / Nghiệm thu')
                            ->numeric()
                            ->default(date('Y')),
                        TextInput::make('publication')
                            ->label('Tạp chí / Hội nghị / Cấp quản lý')
                            ->placeholder('IEEE Access / Đề tài cấp Trường...')
                            ->maxLength(255),
                        TextInput::make('doi_url')
                            ->label('Đường dẫn DOI / Toàn văn bài báo')
                            ->url()
                            ->maxLength(255),
                        Toggle::make('is_featured')
                            ->label('Công trình NCKH tiêu biểu')
                            ->default(false),
                    ]),
            ]);
    }
}
