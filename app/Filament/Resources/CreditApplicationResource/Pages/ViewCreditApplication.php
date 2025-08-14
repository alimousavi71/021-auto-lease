<?php

namespace App\Filament\Resources\CreditApplicationResource\Pages;

use App\Filament\Resources\CreditApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCreditApplication extends ViewRecord
{
    protected static string $resource = CreditApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    protected function afterMount(): void
    {
        // Mark as seen when viewed
        if (!$this->record->is_seen) {
            $this->record->update(['is_seen' => true]);
        }
    }
}
