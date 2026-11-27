<?php

namespace App\Filament\Resources\StudentProjects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class StudentProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Thông tin Đồ án Sinh viên (Ngành KHDL & HTTT)')
                    ->description('Cập nhật đồ án tốt nghiệp, sản phẩm công nghệ tiêu biểu của sinh viên hai ngành Khoa học Dữ liệu và Hệ thống Thông tin')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tên đề tài / Đồ án sinh viên')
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
                        TextInput::make('team_members')
                            ->label('Nhóm sinh viên thực hiện')
                            ->placeholder('VD: Nguyễn Văn A, Trần Thị B (KHDL K15)')
                            ->maxLength(255),
                        TextInput::make('academic_year')
                            ->label('Năm học nghiệm thu')
                            ->placeholder('2025-2026')
                            ->maxLength(50),
                        TextInput::make('technologies')
                            ->label('Công nghệ sử dụng (phân cách bằng dấu phẩy)')
                            ->placeholder('Python, PyTorch, FastAPI, PostgreSQL...')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('problem_statement')
                            ->label('Đặt vấn đề & Bài toán thực tiễn')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('solution')
                            ->label('Giải pháp kỹ thuật & Kết quả đạt được')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Liên kết Mã nguồn & Hiển thị')
                    ->description('Liên kết Demo, GitHub và thiết lập công khai')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_public')
                            ->label('Công khai trên Cổng thông tin')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Đồ án tiêu biểu (Hiển thị Trang chủ)')
                            ->default(false),
                        FileUpload::make('thumbnail')
                            ->label('Ảnh chụp giao diện / Sơ đồ hệ thống')
                            ->image()
                            ->disk('public')
                            ->directory('projects'),
                        TextInput::make('demo_url')
                            ->label('Đường dẫn chạy thử (Live Demo)')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('github_url')
                            ->label('Kho mã nguồn (GitHub / GitLab)')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('video_url')
                            ->label('Video thuyết trình (YouTube URL)')
                            ->url()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
