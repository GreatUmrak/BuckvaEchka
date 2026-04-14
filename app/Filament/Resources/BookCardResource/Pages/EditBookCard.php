<?php

namespace App\Filament\Resources\BookCardResource\Pages;

use App\Filament\Resources\BookCardResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookCard extends EditRecord
{
    protected static string $resource = BookCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}