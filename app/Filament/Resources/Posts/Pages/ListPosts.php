<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Services\DocumentArticleImporter;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importLecturerArticles')
                ->label('📥 Import bài từ Giảng viên (.docx / .html / .md)')
                ->color('warning')
                ->modalHeading('Import Bài viết từ File Giảng viên gửi')
                ->modalDescription(new HtmlString(
                    'Tải lên 1 hoặc nhiều file bài viết do Giảng viên biên soạn (<strong>Word .docx, .html, .md</strong>). '
                    . 'Hệ thống sẽ <strong>tự động bóc tách tiêu đề, trích xuất toàn bộ hình ảnh nhúng trong bài và giữ nguyên 100% bố cục trình bày riêng</strong> của từng bài mà không cần nhập thủ công.<br>'
                    . '<span style="font-size:12px;color:#003876;">💡 File mẫu thử nghiệm có sẵn: '
                    . '<a href="/samples/bai-viet-giang-vien-khdl.docx" download style="text-decoration:underline;font-weight:700;">Tải file Word (.docx) mẫu</a> • '
                    . '<a href="/samples/bai-viet-bo-cuc-tu-do-httt.html" download style="text-decoration:underline;font-weight:700;">Tải file Bố cục đa cột (.html) mẫu</a></span>'
                ))
                ->modalSubmitActionLabel('Import & Đưa lên Web ngay')
                ->modalWidth('2xl')
                ->form([
                    FileUpload::make('document_files')
                        ->label('Chọn (hoặc kéo thả) các file bài viết của Giảng viên (.docx, .html, .htm, .md)')
                        ->disk('public')
                        ->directory('imports/temp-posts')
                        ->multiple()
                        ->reorderable()
                        ->required()
                        ->helperText('Có thể chọn nhiều file cùng lúc để đăng hàng loạt bài viết chỉ với 1 cú nhấp chuột.'),

                    Select::make('category_id')
                        ->label('Chuyên mục đăng tải')
                        ->options(fn () => Category::query()->pluck('name', 'id')->toArray())
                        ->default(fn () => Category::query()->value('id'))
                        ->searchable()
                        ->required(),

                    Select::make('layout_style')
                        ->label('Chế độ hiển thị bố cục trên Website')
                        ->options([
                            'freeform_full' => 'Bố cục Tự do Toàn trang (Giữ nguyên 100% cấu trúc bảng biểu, chia cột, khung màu từ file gốc)',
                            'academic_box'  => 'Bố cục Bài viết Học thuật / Chuyên đề NCKH (Đóng khung tài liệu trang trọng)',
                            'standard'      => 'Bố cục Tin tức Tiêu chuẩn',
                        ])
                        ->default('freeform_full')
                        ->required(),

                    Select::make('status')
                        ->label('Trạng thái sau khi Import')
                        ->options([
                            'published' => 'Xuất bản lên Website ngay lập tức',
                            'draft'     => 'Lưu làm Bản nháp để xem trước',
                        ])
                        ->default('published')
                        ->required(),

                    Toggle::make('is_featured')
                        ->label('Đánh dấu làm Bài viết Tiêu điểm trên Trang chủ')
                        ->default(false),
                ])
                ->action(function (array $data, DocumentArticleImporter $importer): void {
                    $files = (array) ($data['document_files'] ?? []);
                    $importedCount = 0;
                    $lastPost = null;

                    foreach ($files as $relativePath) {
                        $parsed = $importer->importFromPublicDisk(
                            $relativePath,
                            $data['layout_style'] ?? 'freeform_full'
                        );

                        $baseSlug = Str::slug($parsed['title']) ?: 'bai-viet-' . Str::lower(Str::random(6));
                        $slug = $baseSlug;
                        $counter = 1;
                        while (Post::where('slug', $slug)->exists()) {
                            $slug = $baseSlug . '-' . $counter++;
                        }

                        $lastPost = Post::create([
                            'category_id'  => $data['category_id'],
                            'user_id'      => auth()->id() ?? 1,
                            'title'        => $parsed['title'],
                            'slug'         => $slug,
                            'excerpt'      => $parsed['excerpt'],
                            'content'      => $parsed['content'],
                            'thumbnail'    => $parsed['thumbnail'],
                            'status'       => $data['status'] ?? 'published',
                            'is_featured'  => (bool) ($data['is_featured'] ?? false),
                            'published_at' => now(),
                        ]);

                        // Xóa file tạm sau khi đã bóc tách xong nội dung & hình ảnh
                        Storage::disk('public')->delete($relativePath);
                        $importedCount++;
                    }

                    Notification::make()
                        ->title("Đã import thành công {$importedCount} bài viết từ file Giảng viên!")
                        ->body($lastPost ? "Bài mới nhất: \"{$lastPost->title}\" đã sẵn sàng trên Cổng thông tin." : '')
                        ->success()
                        ->send();
                }),

            CreateAction::make()
                ->label('+ Soạn bài thủ công'),
        ];
    }
}
