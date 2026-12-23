<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostPublicationState;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Services\Documents\DocumentValidator;
use App\Services\Documents\DuplicateImport;
use App\Services\Documents\ImportDraft;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Throwable;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('Tất cả')];
        foreach (PostPublicationState::cases() as $state) {
            $tabs[$state->value] = Tab::make($state->label())
                ->badge(fn () => Post::inPublicationState($state)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->inPublicationState($state));
        }
        $tabs['trash'] = Tab::make('Thùng rác')
            ->badge(fn () => Post::onlyTrashed()->count())
            ->modifyQueryUsing(fn (Builder $query) => $query->onlyTrashed());

        return $tabs;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importLecturerArticles')
                ->label('Import bài từ Giảng viên')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->modalHeading('Chọn tài liệu để kiểm tra')
                ->modalDescription(new HtmlString(
                    'Tải lên 1 hoặc nhiều file bài viết do Giảng viên biên soạn (<strong>Word .docx, .html, .md</strong>). '
                    .'Hệ thống tạo bản nháp và mở trang kiểm tra desktop/mobile. Tại đó có thể đổi chuyên mục, chọn ảnh đại diện và xác nhận đăng.<br>'
                    .'<span style="font-size:12px;color:#003876;">💡 File mẫu thử nghiệm có sẵn: '
                    .'<a href="/samples/bai-viet-giang-vien-khdl.docx" download style="text-decoration:underline;font-weight:700;">Tải file Word (.docx) mẫu</a> • '
                    .'<a href="/samples/bai-viet-bo-cuc-tu-do-httt.html" download style="text-decoration:underline;font-weight:700;">Tải file Bố cục đa cột (.html) mẫu</a></span>'
                ))
                ->modalSubmitActionLabel('Đọc tài liệu & kiểm tra')
                ->modalWidth('2xl')
                ->form([
                    FileUpload::make('document_files')
                        ->label('Chọn (hoặc kéo thả) các file bài viết của Giảng viên (.docx, .html, .htm, .md)')
                        ->disk('local')
                        ->storeFiles(false)
                        ->maxFiles(DocumentValidator::MAX_FILES)
                        ->maxSize(DocumentValidator::MAX_KB)
                        ->multiple()
                        ->reorderable()
                        ->required()
                        ->helperText('Tối đa 10 tệp, tổng 50 MB. DOCX tối đa 20 MB, văn bản tối đa 2 MB. Máy chủ có thể giới hạn thấp hơn.'),

                    Select::make('category_id')
                        ->label('Chuyên mục dự kiến')
                        ->helperText('Có thể đổi chuyên mục của từng bài sau khi xem trước.')
                        ->options(fn () => Category::query()->pluck('name', 'id')->toArray())
                        ->exists('categories', 'id')
                        ->searchable()
                        ->required(),

                    Select::make('layout_style')
                        ->label('Chế độ hiển thị bố cục trên Website')
                        ->options([
                            'freeform_full' => 'Bố cục tự do toàn trang',
                            'academic_box' => 'Bố cục Bài viết Học thuật / Chuyên đề NCKH (Đóng khung tài liệu trang trọng)',
                            'standard' => 'Bố cục Tin tức Tiêu chuẩn',
                        ])
                        ->default('freeform_full')
                        ->required(),

                    Toggle::make('is_featured')
                        ->label('Đánh dấu làm Bài viết Tiêu điểm trên Trang chủ')
                        ->default(false),
                ])
                ->action(function (array $data, ImportDraft $drafts): void {
                    $files = array_values($data['document_files']);
                    $created = 0;
                    $errors = [];
                    $entries = [];
                    $firstDraft = null;
                    $total = 0;
                    foreach ($files as $file) {
                        if ($file instanceof TemporaryUploadedFile) {
                            // Tệp hết hạn được báo riêng khi validator xử lý từng tài liệu.
                            $total += @filesize($file->getRealPath()) ?: 0;
                        }
                    }

                    foreach ($files as $index => $file) {
                        $entry = [
                            'filename' => 'Tệp '.($index + 1),
                            'status' => 'error',
                            'messages' => [],
                            'post_id' => null,
                        ];
                        try {
                            if (! $file instanceof TemporaryUploadedFile) {
                                throw new InvalidArgumentException('Vui lòng tải lại tệp.');
                            }
                            $entry['filename'] = $file->getClientOriginalName();
                            if ($total > DocumentValidator::MAX_BATCH_BYTES) {
                                DocumentValidator::removeTemporaryFile($file);
                                throw new InvalidArgumentException('Tổng dung lượng vượt 50 MB.');
                            }
                            $warnings = [];
                            $draft = $drafts->create($file, auth()->id(), $data['category_id'], $data['layout_style'], $data['is_featured'] ?? false, $warnings);
                            $firstDraft ??= $draft;
                            $entry['status'] = 'created';
                            $entry['post_id'] = $draft->id;
                            $entry['messages'] = $warnings;
                            $created++;
                            foreach ($warnings as $warning) {
                                $errors[] = 'Tệp '.($index + 1).': '.$warning;
                            }
                        } catch (DuplicateImport $error) {
                            $entry['status'] = 'duplicate';
                            $entry['post_id'] = $error->post->id;
                            $entry['messages'][] = $error->getMessage();
                            $errors[] = 'Tệp '.($index + 1).': '.$error->getMessage();
                        } catch (InvalidArgumentException $error) {
                            $entry['messages'][] = $error->getMessage();
                            $errors[] = 'Tệp '.($index + 1).': '.$error->getMessage();
                        } catch (Throwable $error) {
                            report($error);
                            $entry['messages'][] = 'Không thể tạo bản nháp.';
                            $errors[] = 'Tệp '.($index + 1).': Không thể tạo bản nháp.';
                        }
                        $entries[] = $entry;
                    }

                    session(['post_import_review' => ['user_id' => auth()->id(), 'entries' => $entries]]);
                    $message = Notification::make()->title("Đã tạo {$created} bản nháp");
                    if ($errors) {
                        $message->warning()->persistent()->body(implode(' ', $errors));
                    } else {
                        $message->success()->body('Hãy kiểm tra nội dung trước khi xuất bản.');
                    }
                    $message->send();
                    $review = $firstDraft;
                    if (! $review) {
                        $duplicateId = collect($entries)->firstWhere('status', 'duplicate')['post_id'] ?? null;
                        $review = $duplicateId ? Post::withTrashed()->find($duplicateId) : null;
                    }
                    if ($review) {
                        $this->redirect($review->trashed()
                            ? PostResource::getUrl('index', ['tab' => 'trash', 'search' => $review->slug])
                            : PostResource::getUrl('review', ['record' => $review]));
                    }
                }),

            CreateAction::make()
                ->label('+ Soạn bài thủ công'),
        ];
    }
}
