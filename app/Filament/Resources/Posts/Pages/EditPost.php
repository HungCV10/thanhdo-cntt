<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\Actions\PostActions;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use App\Services\Documents\ArticlePreview;
use App\Services\PostLifecycle;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $fresh = Post::whereKey($record->getKey())->lockForUpdate()->firstOrFail();
            if ($fresh->status === 'archived' && isset($data['status']) && $data['status'] !== 'archived') {
                throw ValidationException::withMessages(['data.status' => 'Bài đang lưu trữ. Khôi phục về bản nháp trước khi xuất bản.']);
            }
            $status = $data['status'] ?? $fresh->status;
            $data['content'] = app(ArticlePreview::class)->preserveLayout($data['content'], $fresh->content);
            if ($status === 'published' && ($fresh->status !== 'published' || $fresh->content !== $data['content'])) {
                $data['content'] = app(PostLifecycle::class)->preparePublication($data['content']);
            }
            if ($status === 'draft') {
                $data['published_at'] = null;
            }
            $record->setRawAttributes($fresh->getAttributes(), true);
            $record->update($data);

            return $record;
        });
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('review')->label('Xem trước bài đã lưu')
                ->icon('heroicon-o-eye')->color('gray')
                ->url(fn () => PostResource::getUrl('review', ['record' => $this->getRecord()])),
            PostActions::history(),
            DeleteAction::make()->label('Đưa vào thùng rác')->databaseTransaction(),
        ];
    }
}
