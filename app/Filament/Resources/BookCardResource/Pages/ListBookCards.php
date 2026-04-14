<?php

namespace App\Filament\Resources\BookCardResource\Pages;

use App\Filament\Resources\BookCardResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookCards extends ListRecords
{
    protected static string $resource = BookCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}