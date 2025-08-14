<?php

namespace App\Filament\Resources\FreeQuoteRequestResource\Pages;

use App\Filament\Resources\FreeQuoteRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFreeQuoteRequests extends ListRecords
{
    protected static string $resource = FreeQuoteRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
