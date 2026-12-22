<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Services\Documents\ArticlePreview;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Livewire\Attributes\Locked;

class ReviewPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    #[Locked]
    public string $reviewedContentHash = '';

    private ?Carbon $publishAt = null;

    public function mount(int|string $record): void
    {
        parent::mount($record);
        $this->reviewedContentHash = hash('sha256', $this->getRecord()->content);
    }

    public function getTitle(): string
    {
        return 'Kiểm tra bài viết';
    }

    public function getBreadcrumb(): string
    {
        return 'Kiểm tra & xuất bản';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return Arr::only($data, ['title', 'excerpt', 'category_id', 'thumbnail', 'is_featured', 'seo_title', 'seo_description']);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            View::make('filament.posts.import-results')
                ->viewData(fn () => ['entries' => $this->batchResults()])
                ->visible(fn () => $this->batchResults() !== [])
                ->columnSpanFull(),
            View::make('filament.posts.article-preview')
                ->viewData(fn (Get $get) => [
                    'document' => $this->previewDocument($get),
                    'publicationState' => $this->publicationState(),
                ])
                ->columnSpanFull(),
            Section::make('Thông tin trước khi đăng')
                ->description('Tiêu đề và tóm tắt đã được điền tự động. Chọn chuyên mục cuối cùng sau khi xem nội dung.')
                ->schema([
                    TextInput::make('title')->label('Tiêu đề')->required()->maxLength(255)->live(onBlur: true),
                    Textarea::make('excerpt')->label('Tóm tắt')->rows(3)->live(onBlur: true),
                    Select::make('category_id')->label('Chuyên mục')->options(fn () => Category::orderBy('sort_order')->pluck('name', 'id'))
                        ->searchable()->required()->exists('categories', 'id')->live(),
                    Toggle::make('is_featured')->label('Bài viết nổi bật'),
                ])->columnSpan(1),
            Section::make('Ảnh đại diện và SEO')
                ->schema([
                    Select::make('thumbnail')->label('Ảnh đại diện')
                        ->options(fn () => app(ArticlePreview::class)->thumbnailOptions($this->getRecord()))
                        ->rules(fn () => [Rule::in(array_keys(app(ArticlePreview::class)->thumbnailOptions($this->getRecord())))])
                        ->placeholder('Không chọn ảnh đại diện')->live()
                        ->helperText('Chọn ảnh có sẵn trong tài liệu. Để tải ảnh khác, mở Chỉnh sửa nội dung.'),
                    View::make('filament.posts.thumbnail-preview')
                        ->viewData(fn (Get $get) => ['url' => app(ArticlePreview::class)->imageUrl(is_string($get('thumbnail')) ? $get('thumbnail') : null)]),
                    TextInput::make('seo_title')->label('Tiêu đề SEO')->maxLength(255),
                    Textarea::make('seo_description')->label('Mô tả SEO')->maxLength(500)->rows(2),
                ])->columnSpan(1),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('editContent')->label('Chỉnh sửa nội dung')
                ->color('gray')->icon('heroicon-o-pencil-square')
                ->url(fn () => PostResource::getUrl('edit', ['record' => $this->getRecord()])),
            $this->publishAction('publishReviewed'),
        ];
    }

    protected function publishAction(string $name): Action
    {
        return Action::make($name)->label('Xuất bản / Hẹn giờ')
            ->icon('heroicon-o-check-circle')
            ->visible(fn () => $this->getRecord()->status === 'draft')
            ->requiresConfirmation()
            ->modalHeading('Xác nhận nội dung và chuyên mục')
            ->modalDescription('Lưu các thông tin đang chỉnh sửa và xuất bản bài viết. Nếu chọn thời điểm trong tương lai, bài sẽ tự hiển thị khi đến hạn.')
            ->schema([
                DateTimePicker::make('published_at')->label('Thời điểm đăng (để trống để đăng ngay)')->minDate(now()),
            ])
            ->modalSubmitActionLabel('Xác nhận đăng')
            ->action(function (array $data): void {
                $this->publishAt = filled($data['published_at'] ?? null) ? Carbon::parse($data['published_at']) : now();
                $this->save(false);
            });
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label(fn () => $this->getRecord()->status === 'draft' ? 'Lưu bản nháp' : 'Lưu thay đổi bài viết')->color('gray'),
            $this->publishAction('publishReviewedFooter'),
            Action::make('backToPosts')->label('Về danh sách')->color('gray')->url(PostResource::getUrl('index')),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $fresh = Post::whereKey($record->getKey())->lockForUpdate()->firstOrFail();
            if ($this->publishAt !== null) {
                if ($fresh->status !== 'draft' || hash('sha256', $fresh->content) !== $this->reviewedContentHash) {
                    Notification::make()->danger()->persistent()->title('Bài đã thay đổi')
                        ->body('Tải lại trang và kiểm tra nội dung trước khi đăng.')->send();
                    throw ValidationException::withMessages(['data.title' => 'Bài đã thay đổi. Tải lại trang và kiểm tra nội dung trước khi đăng.']);
                }

                try {
                    $content = app(ArticlePreview::class)->safeContent($fresh->content);
                } catch (InvalidArgumentException $error) {
                    throw ValidationException::withMessages(['data.title' => $error->getMessage()]);
                }

                $text = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (trim(preg_replace('/[\s\p{Z}\p{Cf}]+/u', ' ', $text)) === '' && ! preg_match('/<img\b[^>]*\bsrc="/i', $content)) {
                    throw ValidationException::withMessages(['data.title' => 'Bài chưa có nội dung hợp lệ để xuất bản.']);
                }

                $data['content'] = $content;
                $data['status'] = 'published';
                $data['published_at'] = $this->publishAt;
            }

            $record->setRawAttributes($fresh->getAttributes(), true);
            $record->update($data);
            $this->reviewedContentHash = hash('sha256', $record->content);

            return $record;
        });
    }

    protected function getSavedNotificationTitle(): ?string
    {
        if ($this->publishAt !== null) {
            return $this->publishAt->isFuture() ? 'Đã lên lịch xuất bản' : 'Đã xuất bản bài viết';
        }

        return 'Đã lưu thông tin bài viết';
    }

    private function publicationState(): string
    {
        $post = $this->getRecord();
        if ($post->status === 'draft') {
            return 'Bản nháp · Chưa công khai';
        }
        if ($post->status === 'published' && $post->published_at) {
            return $post->published_at->isFuture()
                ? 'Hẹn giờ · '.$post->published_at->format('d/m/Y H:i')
                : 'Đang công khai';
        }

        return 'Chưa công khai';
    }

    private function previewDocument(Get $get): string
    {
        $post = $this->getRecord();
        $service = app(ArticlePreview::class);
        try {
            $safeContent = $service->safeContent($post->content);
        } catch (InvalidArgumentException) {
            $safeContent = '<p>Nội dung quá lớn để xem trước. Hãy kiểm tra trong trang chỉnh sửa.</p>';
        }
        $category = $get('category_id');

        return view('filament.posts.preview-document', [
            'title' => is_string($get('title')) ? $get('title') : '',
            'excerpt' => is_string($get('excerpt')) ? $get('excerpt') : '',
            'category' => is_numeric($category) ? Category::whereKey($category)->value('name') : null,
            'author' => $post->author?->name,
            'date' => $post->published_at?->format('d/m/Y H:i'),
            'thumbnailUrl' => $service->imageUrl(is_string($get('thumbnail')) ? $get('thumbnail') : null),
            'safeContent' => $safeContent,
            'freeform' => str_contains($safeContent, 'data-imported-layout="freeform_full"'),
        ])->render();
    }

    private function batchResults(): array
    {
        $batch = session('post_import_review', []);
        if (($batch['user_id'] ?? null) !== auth()->id()) {
            return [];
        }
        $entries = $batch['entries'] ?? [];
        $posts = Post::whereIn('id', array_filter(array_column($entries, 'post_id')))
            ->get(['id', 'slug', 'title', 'status', 'published_at'])->keyBy('id');

        return array_map(function ($entry) use ($posts) {
            $entry['post'] = $posts->get($entry['post_id'] ?? null);
            $entry['current'] = $entry['post']?->is($this->getRecord()) ?? false;

            return $entry;
        }, $entries);
    }
}
