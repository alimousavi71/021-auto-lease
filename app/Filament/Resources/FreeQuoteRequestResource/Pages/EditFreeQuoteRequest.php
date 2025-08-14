<?php

namespace App\Filament\Resources\FreeQuoteRequestResource\Pages;

use App\Filament\Resources\FreeQuoteRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFreeQuoteRequest extends EditRecord
{
    protected static string $resource = FreeQuoteRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
