<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Services\PostLifecycle;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data['status'] === 'published') {
            $data['content'] = app(PostLifecycle::class)->preparePublication($data['content']);
        } else {
            $data['published_at'] = null;
        }

        return $data;
    }
}
