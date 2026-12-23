<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Posts\Actions\PostActions;
use App\Models\Post;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestPostsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Bài viết cập nhật gần đây')
            ->query(
                Post::query()->with(['category', 'author'])->latest('updated_at')->latest('id')
            )
            ->paginated([5, 10, 20, 50])
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('title')
                    ->label('Tiêu đề bài viết')
                    ->weight('bold')
                    ->limit(65)
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Chuyên mục')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('publication_state')
                    ->label('Trạng thái')
                    ->state(fn (Post $record): string => $record->publicationState()->label())
                    ->badge()
                    ->color(fn (Post $record): string => $record->publicationState()->color()),
                IconColumn::make('is_featured')
                    ->label('Tiêu điểm')
                    ->boolean(),
                TextColumn::make('view_count')
                    ->label('Lượt xem')
                    ->numeric(),
                TextColumn::make('published_at')
                    ->label('Ngày đăng')
                    ->dateTime('d/m/Y H:i')->placeholder('Chưa đặt'),
                TextColumn::make('updated_at')->label('Cập nhật')->since(),
            ])
            ->recordActions([
                PostActions::review(),
            ]);
    }
}
