<?php

namespace App\Filament\Resources\ResearchProjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResearchProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Tên đề tài / Bài báo')
                    ->searchable()
                    ->limit(50)
                    ->sortable(),
                TextColumn::make('authors')
                    ->label('Tác giả')
                    ->searchable()
                    ->limit(35),
                TextColumn::make('year')
                    ->label('Năm')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Loại')
                    ->badge(),
                IconColumn::make('is_featured')
                    ->label('Tiêu biểu')
                    ->boolean(),
            ])
            ->defaultSort('year', 'desc')
            ->paginated([4, 6, 10, 20])
            ->defaultPaginationPageOption(4)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
