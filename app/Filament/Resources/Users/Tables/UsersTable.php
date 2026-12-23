<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use App\Services\AdminAccounts;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Họ và tên')
                    ->searchable()
                    ->description(fn (User $record): ?string => $record->is(auth()->user()) ? 'Tài khoản của bạn' : null)
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('role')
                    ->label('Vai trò')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'admin' ? 'Quản trị viên' : 'Người dùng')
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'primary',
                        default => 'gray',
                    }),
                TextColumn::make('account_state')->label('Trạng thái')
                    ->state(fn (User $record): string => $record->is_active ? 'Đang hoạt động' : 'Đã khóa')
                    ->badge()->color(fn (User $record): string => $record->is_active ? 'success' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('role')->label('Vai trò')->options(['admin' => 'Quản trị viên', 'user' => 'Người dùng']),
                TernaryFilter::make('is_active')->label('Hoạt động')->trueLabel('Đang hoạt động')->falseLabel('Đã khóa'),
            ])
            ->recordActions([
                EditAction::make()->label('Chỉnh sửa'),
                Action::make('toggleActive')
                    ->label(fn (User $record) => $record->is_active ? 'Khóa tài khoản' : 'Mở khóa')
                    ->icon(fn (User $record) => $record->is_active ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                    ->color(fn (User $record) => $record->is_active ? 'warning' : 'success')
                    ->visible(fn (User $record) => ! $record->is(auth()->user()))
                    ->requiresConfirmation()
                    ->modalDescription('Thay đổi trạng thái truy cập và thu hồi các phiên database của tài khoản này.')
                    ->action(function (User $record): void {
                        $updated = app(AdminAccounts::class)->update(auth()->user(), $record, ['is_active' => ! $record->is_active]);
                        $record->setRawAttributes($updated->getAttributes(), true);
                        Notification::make()->success()->title($updated->is_active ? 'Đã mở khóa' : 'Đã khóa tài khoản')->send();
                    }),
            ]);
    }
}
