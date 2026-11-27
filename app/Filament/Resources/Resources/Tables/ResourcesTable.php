<?php

namespace App\Filament\Resources\Resources\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResourcesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Tên tài nguyên')
                    ->searchable()
                    ->limit(50)
                    ->sortable(),
                TextColumn::make('subject')
                    ->label('Chủ đề')
                    ->badge(),
                TextColumn::make('type')
                    ->label('Loại')
                    ->badge(),
                TextColumn::make('download_count')
                    ->label('Lượt xem/tải')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_public')
                    ->label('Công khai')
                    ->boolean(),
            ])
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
