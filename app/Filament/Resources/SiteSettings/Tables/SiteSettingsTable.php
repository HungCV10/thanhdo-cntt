<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label('Tên cài đặt')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Key')
                    ->searchable(),
                TextColumn::make('group')
                    ->label('Nhóm')
                    ->badge(),
                TextColumn::make('value')
                    ->label('Giá trị')
                    ->limit(50),
            ])
            ->paginated([8, 15, 30, 50])
            ->defaultPaginationPageOption(8)
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
