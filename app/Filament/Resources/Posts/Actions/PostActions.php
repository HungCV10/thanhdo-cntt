<?php

namespace App\Filament\Resources\Posts\Actions;

use App\Enums\PostPublicationState;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use App\Services\PostLifecycle;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

final class PostActions
{
    public static function review(): Action
    {
        return Action::make('review')->label('Kiểm tra bài')
            ->icon('heroicon-o-eye')
            ->visible(fn (Post $record) => ! $record->trashed())
            ->url(fn (Post $record) => PostResource::getUrl('review', ['record' => $record]));
    }

    public static function archive(): Action
    {
        return Action::make('archive')->label('Lưu trữ')
            ->icon('heroicon-o-archive-box')->color('gray')
            ->visible(fn (Post $record) => ! $record->trashed() && $record->status !== 'archived')
            ->requiresConfirmation()
            ->modalHeading('Lưu trữ bài viết')
            ->modalDescription('Bài sẽ được gỡ khỏi website và không xuất hiện trong sitemap. Nội dung, ảnh và đường dẫn được giữ để có thể đưa về bản nháp.')
            ->modalSubmitActionLabel('Xác nhận lưu trữ')
            ->action(function (Post $record): void {
                app(PostLifecycle::class)->archive(auth()->user(), $record);
                Notification::make()->success()->title('Đã lưu trữ bài viết')->send();
            });
    }

    public static function returnToDraft(): Action
    {
        return Action::make('returnToDraft')
            ->label(fn (Post $record) => match ($record->publicationState()) {
                PostPublicationState::Archived => 'Khôi phục bản nháp',
                PostPublicationState::Scheduled => 'Hủy lịch đăng',
                PostPublicationState::Published => 'Gỡ bài về bản nháp',
                default => 'Chuyển về bản nháp',
            })
            ->icon('heroicon-o-arrow-uturn-left')->color('warning')
            ->visible(fn (Post $record) => ! $record->trashed() && $record->status !== 'draft')
            ->requiresConfirmation()
            ->modalDescription('Bài sẽ trở về bản nháp và bỏ thời điểm xuất bản cũ. Hãy kiểm tra trước khi đăng lại.')
            ->modalSubmitActionLabel('Xác nhận')
            ->action(function (Post $record): void {
                app(PostLifecycle::class)->returnToDraft(auth()->user(), $record);
                Notification::make()->success()->title('Đã chuyển về bản nháp')->send();
            });
    }

    public static function history(): Action
    {
        return Action::make('history')->label('Lịch sử chỉnh sửa')
            ->icon('heroicon-o-clock')->color('gray')
            ->visible(fn (Post $record) => ! $record->trashed())
            ->url(fn (Post $record) => PostResource::getUrl('history', ['record' => $record]));
    }

    public static function bulkArchive(): BulkAction
    {
        return BulkAction::make('archiveSelected')->label('Lưu trữ đã chọn')
            ->icon('heroicon-o-archive-box')->color('gray')
            ->authorizeIndividualRecords('update')
            ->requiresConfirmation()
            ->modalDescription('Các bài được chọn sẽ ngừng hiển thị công khai. Có thể khôi phục từng bài về bản nháp.')
            ->modalSubmitActionLabel('Xác nhận lưu trữ')
            ->databaseTransaction()
            ->action(function (Collection $records): void {
                $count = 0;
                foreach ($records->sortBy('id') as $record) {
                    if (app(PostLifecycle::class)->archive(auth()->user(), $record)) {
                        $count++;
                    }
                }
                Notification::make()->success()->title("Đã lưu trữ {$count} bài viết")->send();
            })
            ->deselectRecordsAfterCompletion();
    }
}
