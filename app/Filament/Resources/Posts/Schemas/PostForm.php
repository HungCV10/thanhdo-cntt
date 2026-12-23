<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use App\Services\DocumentArticleImporter;
use App\Services\Documents\DocumentValidator;
use App\Services\Documents\ImportDraft;
use App\Services\Documents\ImportFingerprints;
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
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Throwable;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('⚡ Nạp tự động từ File Giảng viên gửi (.docx, .html, .md)')
                    ->visible(fn (?Post $record) => $record?->status !== 'archived')
                    ->description('Nội dung được lọc và điền vào biểu mẫu. Kiểm tra bố cục và trạng thái trước khi lưu.')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('quick_import_file')
                            ->label('Tải lên file bài viết (.docx / .html / .md) để tự động bóc tách nội dung')
                            ->disk('local')
                            ->storeFiles(false)
                            ->maxSize(DocumentValidator::MAX_KB)
                            ->dehydrated(false)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set, string $operation, ?Post $record): void {
                                $file = is_array($state) ? reset($state) : $state;
                                if (! $file instanceof TemporaryUploadedFile) {
                                    return;
                                }

                                $importer = app(DocumentArticleImporter::class);
                                try {
                                    $parsed = $importer->import($file);
                                    if ($duplicate = ImportFingerprints::findDuplicate($parsed, $record?->getKey())) {
                                        $importer->discardImages();
                                        Notification::make()->warning()->persistent()->title('Tài liệu trùng với bài đã có')
                                            ->body($duplicate->trashed()
                                                ? 'Bài trùng đang trong thùng rác. Khôi phục bài cũ trước khi cập nhật.'
                                                : 'Hãy tìm bài hiện tại trong danh sách để kiểm tra hoặc cập nhật.')
                                            ->send();

                                        return;
                                    }
                                } catch (Throwable $error) {
                                    $importer->discardImages();
                                    if (! $error instanceof InvalidArgumentException) {
                                        report($error);
                                    }
                                    Notification::make()->danger()->title('Không thể nhập tài liệu')
                                        ->body($error instanceof InvalidArgumentException ? $error->getMessage() : 'Vui lòng kiểm tra tệp và thử lại.')
                                        ->send();

                                    return;
                                } finally {
                                    $set('quick_import_file', []);
                                }

                                $set('title', $parsed['title']);
                                if ($operation === 'create') {
                                    $set('slug', ImportDraft::uniqueSlug($parsed['title']));
                                }
                                $set('status', 'draft');
                                $set('excerpt', $parsed['excerpt']);
                                $set('content', $parsed['content']);
                                $set('seo_title', $parsed['seo_title']);
                                $set('seo_description', $parsed['seo_description']);
                                if ($parsed['thumbnail']) {
                                    $set('thumbnail', [$parsed['thumbnail']]);
                                }

                                $notification = Notification::make()->title('Đã nhập nội dung vào biểu mẫu')
                                    ->body('Trạng thái đã chuyển sang bản nháp. Lưu bản nháp của bài đang đăng sẽ gỡ bài khỏi website. '.implode(' ', $parsed['warnings']));
                                $parsed['warnings'] ? $notification->warning()->persistent() : $notification->success();
                                $notification->send();
                            }),
                    ]),

                Section::make('Nội dung Bài viết & Tin tức')
                    ->description('Nội dung được nạp từ file hoặc soạn thảo trực tiếp (kiểm tra bố cục trước khi đăng)')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tiêu đề bài viết')
                            ->placeholder('Nhập tiêu đề bài viết rõ ràng, súc tích...')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, string $operation): void {
                                if ($operation === 'create') {
                                    $set('slug', ImportDraft::uniqueSlug($state ?? ''));
                                }
                            })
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
                            ->label('Nội dung chi tiết')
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
                            ->options(fn (?Post $record) => [
                                'published' => 'Xuất bản / Hẹn giờ',
                                'draft' => 'Bản nháp (Chờ duyệt)',
                                ...($record?->status === 'archived' ? ['archived' => 'Lưu trữ'] : []),
                            ])
                            ->disabled(fn (?Post $record) => $record?->status === 'archived')
                            ->helperText('Nên lưu bản nháp rồi dùng Kiểm tra bài để xem trước và xác nhận đăng.')
                            ->default('draft')
                            ->live()
                            ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                                if ($state === 'published' && blank($get('published_at'))) {
                                    $set('published_at', now()->format('Y-m-d H:i:s'));
                                }
                            })
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->label('Thời điểm đăng bài')
                            ->disabled(fn (?Post $record) => $record?->status === 'archived')
                            ->requiredIf('status', 'published'),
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
