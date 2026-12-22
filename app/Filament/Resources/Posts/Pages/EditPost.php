<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('review')->label('Xem trước bài đã lưu')
                ->icon('heroicon-o-eye')->color('gray')
                ->url(fn () => PostResource::getUrl('review', ['record' => $this->getRecord()])),
            DeleteAction::make(),
        ];
    }
}
