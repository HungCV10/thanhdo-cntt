<?php

namespace App\Filament\Resources\Resources\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Thông tin Học liệu số & Tài liệu học tập')
                    ->description('Đề cương học phần, bài giảng, giáo trình phục vụ sinh viên ngành Khoa học Dữ liệu & Hệ thống Thông tin')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tên tài liệu / Học liệu')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('type')
                            ->label('Định dạng học liệu')
                            ->options([
                                'document' => 'Tài liệu học tập (PDF, Word, Slide)',
                                'video' => 'Video bài giảng / Hướng dẫn thực hành',
                                'link' => 'Liên kết kho dữ liệu / Tài nguyên mở',
                            ])
                            ->default('document')
                            ->required(),
                        TextInput::make('subject')
                            ->label('Học phần / Chuyên ngành')
                            ->placeholder('Khoa học dữ liệu, Cơ sở dữ liệu lớn, Phân tích HTTT...')
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Mô tả nội dung & Hướng dẫn sử dụng')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Tệp đính kèm & Đường dẫn')
                    ->description('Tải lên tệp tài liệu hoặc gắn liên kết ngoài')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_public')
                            ->label('Cho phép sinh viên tải về công khai')
                            ->default(true),
                        FileUpload::make('file_path')
                            ->label('Tệp đính kèm (PDF/DOCX/ZIP)')
                            ->disk('public')
                            ->directory('resources'),
                        TextInput::make('external_url')
                            ->label('Hoặc đường dẫn ngoài (Google Drive / URL)')
                            ->url()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
