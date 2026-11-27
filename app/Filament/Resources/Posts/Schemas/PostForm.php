<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Services\DocumentArticleImporter;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('⚡ Nạp tự động từ File Giảng viên gửi (.docx, .html, .md)')
                    ->description('Chỉ cần kéo thả file Word (.docx), HTML hoặc Markdown của giảng viên vào ô dưới đây: hệ thống sẽ tự động điền Tiêu đề, Tóm tắt, tách Hình ảnh và giữ nguyên toàn bộ Bố cục riêng của bài viết.')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('quick_import_file')
                            ->label('Tải lên file bài viết (.docx / .html / .md) để tự động bóc tách nội dung')
                            ->disk('public')
                            ->directory('imports/temp-posts')
                            ->dehydrated(false)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (! $state) {
                                    return;
                                }

                                // Livewire temporary file hoặc relative path trên disk public
                                $importer = app(DocumentArticleImporter::class);

                                if (is_object($state) && method_exists($state, 'store')) {
                                    $relativePath = $state->store('imports/temp-posts', 'public');
                                } else {
                                    $relativePath = is_array($state) ? reset($state) : (string) $state;
                                }

                                if (! $relativePath || ! Storage::disk('public')->exists($relativePath)) {
                                    return;
                                }

                                $parsed = $importer->importFromPublicDisk($relativePath, 'freeform_full');

                                $set('title', $parsed['title']);
                                $set('slug', Str::slug($parsed['title']) . '-' . Str::lower(Str::random(4)));
                                $set('excerpt', $parsed['excerpt']);
                                $set('content', $parsed['content']);
                                if ($parsed['thumbnail']) {
                                    $set('thumbnail', [$parsed['thumbnail']]);
                                }

                                Storage::disk('public')->delete($relativePath);

                                Notification::make()
                                    ->title('Đã tự động bóc tách nội dung & bố cục từ file!')
                                    ->body('Tiêu đề, tóm tắt, hình ảnh và bố cục gốc đã được nạp vào bài viết.')
                                    ->success()
                                    ->send();
                            }),
                    ]),

                Section::make('Nội dung Bài viết & Tin tức')
                    ->description('Nội dung được nạp từ file hoặc soạn thảo trực tiếp (hỗ trợ cả mã HTML bố cục tự do)')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tiêu đề bài viết')
                            ->placeholder('Nhập tiêu đề bài viết rõ ràng, súc tích...')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state)))
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Đường dẫn tĩnh (URL Slug)')
                            ->helperText('Tự động tạo từ tiêu đề bài viết')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),
                        Textarea::make('excerpt')
                            ->label('Tóm tắt ngắn (Sapo)')
                            ->placeholder('Đoạn mô tả ngắn 2–3 câu hiển thị ngoài trang danh sách tin tức...')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung chi tiết (Giữ nguyên bố cục từ file Import)')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Phân loại & Xuất bản')
                    ->description('Thiết lập chuyên mục, trạng thái và ảnh đại diện')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('category_id')
                            ->label('Danh mục hiển thị (Liên kết trực tiếp các trang Menu)')
                            ->relationship(
                                name: 'category',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->orderBy('sort_order')
                            )
                            ->helperText('Bài viết sẽ tự động hiển thị trên trang Tin tức VÀ trang Menu tương ứng với danh mục bạn chọn (Chương trình đào tạo, Nghiên cứu KH, Đồ án SV hoặc Học kỳ Doanh nghiệp).')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('status')
                            ->label('Trạng thái xuất bản')
                            ->options([
                                'published' => 'Đã xuất bản (Hiển thị công khai)',
                                'draft' => 'Bản nháp (Chờ duyệt)',
                            ])
                            ->default('published')
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->label('Thời điểm đăng bài')
                            ->default(now()),
                        Select::make('user_id')
                            ->label('Người biên tập')
                            ->relationship('author', 'name')
                            ->default(fn () => auth()->id())
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Ghim làm Tin tiêu điểm Trang chủ')
                            ->default(false),
                        FileUpload::make('thumbnail')
                            ->label('Ảnh đại diện bài viết')
                            ->image()
                            ->disk('public')
                            ->directory('posts'),
                        TextInput::make('seo_title')
                            ->label('Tiêu đề SEO (Tùy chọn)')
                            ->maxLength(255),
                        Textarea::make('seo_description')
                            ->label('Mô tả SEO (Tùy chọn)')
                            ->rows(2),
                    ]),
            ]);
    }
}
