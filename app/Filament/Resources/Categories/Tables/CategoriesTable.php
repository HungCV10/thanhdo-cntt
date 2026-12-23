<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Tên danh mục')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('category_type')
                    ->label('Loại')
                    ->state(fn (Category $record): string => $record->isSystem() ? 'Hệ thống' : 'Tùy chỉnh')
                    ->badge()
                    ->color(fn (Category $record): string => $record->isSystem() ? 'info' : 'gray'),
                TextColumn::make('posts_count')
                    ->label('Số bài (kể cả thùng rác)')
                    ->counts(['posts' => fn ($query) => $query->withTrashed()])
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Thứ tự')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->paginated([5, 10, 20, 50])
            ->defaultPaginationPageOption(10)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->databaseTransaction(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorizeIndividualRecords('delete')->databaseTransaction(),
                ]),
            ]);
    }
}
