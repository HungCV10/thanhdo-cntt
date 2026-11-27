<?php

namespace App\Filament\Resources\Media\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('filename')
                    ->label('Tên định danh tệp')
                    ->required()
                    ->maxLength(255),
                TextInput::make('alt_text')
                    ->label('Văn bản thay thế (Alt Text)')
                    ->maxLength(255),
                FileUpload::make('path')
                    ->label('Tệp hình ảnh')
                    ->image()
                    ->required()
                    ->disk('public')
                    ->directory('media')
                    ->columnSpanFull(),
            ]);
    }
}
