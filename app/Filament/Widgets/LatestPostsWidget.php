<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestPostsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('BÀI VIẾT & TIN TỨC CẬP NHẬT GẦN ĐÂY')
            ->description('Danh sách các bài viết, tin tức hoạt động mới nhất của Khoa Công nghệ thông tin')
            ->query(
                Post::query()->with(['category', 'author'])->latest('published_at')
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
                TextColumn::make('status')
                    ->label('Trạng thái')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'published' => 'Đã xuất bản',
                        'draft' => 'Bản nháp',
                        'archived' => 'Lưu trữ',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'archived' => 'gray',
                        default => 'gray',
                    }),
                IconColumn::make('is_featured')
                    ->label('Tiêu điểm')
                    ->boolean(),
                TextColumn::make('view_count')
                    ->label('Lượt xem')
                    ->numeric(),
                TextColumn::make('published_at')
                    ->label('Ngày đăng')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Biên tập')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn (Post $record): string => PostResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
