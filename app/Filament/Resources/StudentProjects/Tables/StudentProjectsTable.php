<?php

namespace App\Filament\Resources\StudentProjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Ảnh'),
                TextColumn::make('title')
                    ->label('Tên đồ án sinh viên')
                    ->weight('bold')
                    ->searchable()
                    ->limit(50)
                    ->sortable(),
                TextColumn::make('team_members')
                    ->label('Nhóm sinh viên')
                    ->limit(35),
                TextColumn::make('technologies')
                    ->label('Công nghệ')
                    ->limit(35),
                TextColumn::make('academic_year')
                    ->label('Năm học')
                    ->badge()
                    ->color('primary'),
                IconColumn::make('is_featured')
                    ->label('Tiêu biểu')
                    ->boolean(),
                IconColumn::make('is_public')
                    ->label('Công khai')
                    ->boolean(),
            ])
            ->paginated([4, 6, 10, 20])
            ->defaultPaginationPageOption(4)
            ->recordActions([
                EditAction::make()->label('Biên tập'),
                DeleteAction::make()->label('Xóa'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
