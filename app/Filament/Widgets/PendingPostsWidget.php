<?php

namespace App\Filament\Widgets;

use App\Enums\PostPublicationState;
use App\Filament\Resources\Posts\Actions\PostActions;
use App\Models\Post;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingPostsWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Bài cần xử lý')
            ->description('Bản nháp và bài có trạng thái chưa hợp lệ.')
            ->query(Post::query()->with(['category', 'author'])
                ->where(fn (Builder $query) => $query->where('status', 'draft')
                    ->orWhere(fn (Builder $query) => $query->inPublicationState(PostPublicationState::NeedsReview)))
                ->latest('updated_at')->latest('id'))
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Không có bài cần xử lý')
            ->columns([
                TextColumn::make('title')->label('Tiêu đề')->wrap()->searchable(),
                TextColumn::make('category.name')->label('Chuyên mục'),
                TextColumn::make('publication_state')->label('Trạng thái')
                    ->state(fn (Post $record): string => $record->publicationState()->label())
                    ->badge()->color(fn (Post $record): string => $record->publicationState()->color()),
                TextColumn::make('updated_at')->label('Cập nhật')->since(),
            ])
            ->recordActions([PostActions::review()]);
    }
}
