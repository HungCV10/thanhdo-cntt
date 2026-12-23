<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\Documents\ArticlePreview;
use App\Services\PostHistory;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

class HistoryPost extends Page
{
    use InteractsWithRecord;
    use WithPagination;

    protected static string $resource = PostResource::class;

    protected string $view = 'filament.posts.history';

    #[Locked]
    public ?int $selectedRevisionId = null;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        Gate::authorize('view', $this->getRecord());
        $this->selectedRevisionId = $this->getRecord()->revisions()->latest('id')->value('id');
    }

    public function hydrate(): void
    {
        Gate::authorize('view', $this->getRecord());
    }

    public function getTitle(): string
    {
        return 'Lịch sử chỉnh sửa';
    }

    public function getBreadcrumb(): string
    {
        return 'Lịch sử chỉnh sửa';
    }

    public function selectRevision(int $id): void
    {
        Gate::authorize('view', $this->getRecord());
        $this->selectedRevisionId = $this->getRecord()->revisions()->findOrFail($id)->id;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('review')->label('Về trang kiểm tra')
                ->color('gray')->icon('heroicon-o-arrow-left')
                ->url(fn () => PostResource::getUrl('review', ['record' => $this->getRecord()])),
            Action::make('restoreVersion')->label('Khôi phục phiên bản đã chọn')
                ->icon('heroicon-o-arrow-uturn-left')
                ->visible(fn () => $this->selectedRevisionId !== null)
                ->requiresConfirmation()
                ->modalHeading('Khôi phục phiên bản về bản nháp')
                ->modalDescription('Lưu nội dung hiện tại trong lịch sử. Bài được chuyển về bản nháp, giữ URL, tác giả và lượt xem hiện có. Nếu chuyên mục cũ đã bị xóa, giữ chuyên mục hiện tại. Kiểm tra trước khi đăng lại.')
                ->modalSubmitActionLabel('Xác nhận khôi phục')
                ->action(function (): void {
                    abort_if($this->selectedRevisionId === null, 404);
                    $changed = app(PostHistory::class)->restoreVersion(auth()->user(), $this->getRecord(), $this->selectedRevisionId);
                    Notification::make()->success()->title($changed ? 'Đã khôi phục bản nháp' : 'Bản nháp hiện tại đã giống phiên bản này')->send();
                    $this->redirect(PostResource::getUrl('review', ['record' => $this->getRecord()]));
                }),
        ];
    }

    protected function getViewData(): array
    {
        /** @var Post $post */
        $post = $this->getRecord();
        Gate::authorize('view', $post);
        $revisions = $post->revisions()->latest('id')->paginate(10, [
            'id', 'post_id', 'event', 'actor_name', 'changed_fields', 'restored_from_id', 'created_at',
        ], 'historyPage');
        $selected = $this->selectedRevisionId ? $post->revisions()->findOrFail($this->selectedRevisionId) : null;

        return [
            'post' => $post,
            'revisions' => $revisions,
            'selected' => $selected,
            'currentDocument' => $this->preview($post->getAttributes()),
            'revisionDocument' => $selected ? $this->preview($selected->snapshot) : null,
        ];
    }

    private function preview(array $data): string
    {
        $service = app(ArticlePreview::class);
        try {
            $content = $service->safeContent((string) ($data['content'] ?? ''));
        } catch (InvalidArgumentException) {
            $content = '<p>Nội dung quá lớn để xem trước.</p>';
        }
        $category = isset($data['category_id']) ? Category::whereKey($data['category_id'])->value('name') : null;

        return view('filament.posts.preview-document', [
            'title' => (string) ($data['title'] ?? ''),
            'excerpt' => $data['excerpt'] ?? null,
            'category' => $category ?? 'Chuyên mục cũ không còn',
            'author' => isset($data['user_id']) ? User::whereKey($data['user_id'])->value('name') : null,
            'date' => filled($data['published_at'] ?? null) ? Carbon::parse($data['published_at'])->format('d/m/Y H:i') : null,
            'thumbnailUrl' => $service->imageUrl($data['thumbnail'] ?? null),
            'safeContent' => $content,
            'freeform' => str_contains($content, 'data-imported-layout="freeform_full"'),
        ])->render();
    }
}
