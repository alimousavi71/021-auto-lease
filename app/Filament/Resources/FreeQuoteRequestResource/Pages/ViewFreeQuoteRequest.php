<?php

namespace App\Filament\Resources\FreeQuoteRequestResource\Pages;

use App\Filament\Resources\FreeQuoteRequestResource;
use Filament\Actions;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewFreeQuoteRequest extends ViewRecord
{
    protected static string $resource = FreeQuoteRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Personal Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('first_name')
                                    ->label('First Name'),
                                TextEntry::make('last_name')
                                    ->label('Last Name'),
                                TextEntry::make('email')
                                    ->label('Email Address'),
                                TextEntry::make('phone_number')
                                    ->label('Phone Number'),
                                TextEntry::make('zip_code')
                                    ->label('Zip Code'),
                            ]),
                    ]),

                Section::make('Vehicle Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('car.name')
                                    ->label('Selected Car')
                                    ->placeholder('No car selected'),
                                IconEntry::make('know_vehicle')
                                    ->label('Knows Vehicle')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('warning'),
                            ]),
                    ]),

                Section::make('Financial Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('credit_score')
                                    ->label('Credit Score')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'Excellent (720+)' => 'success',
                                        'Good (690-719)' => 'info',
                                        'Fair (630-689)' => 'warning',
                                        'Poor (300-629)' => 'danger',
                                        default => 'gray',
                                    }),
                                IconEntry::make('working_with_021_auto_leasing')
                                    ->label('Working with 021 Auto Leasing')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),
                            ]),
                    ]),

                Section::make('Purchase Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('purchase_timeframe')
                                    ->label('Purchase Timeframe')
                                    ->badge(),
                                IconEntry::make('trading_current_vehicle')
                                    ->label('Trading Current Vehicle')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('gray'),
                            ]),
                    ]),

                Section::make('Additional Information')
                    ->schema([
                        TextEntry::make('additional_information')
                            ->label('Additional Information')
                            ->placeholder('No additional information provided')
                            ->columnSpanFull(),
                    ]),

                Section::make('Request Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Request Submitted')
                                    ->dateTime(),
                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime(),
                            ]),
                    ]),
            ]);
    }
}
