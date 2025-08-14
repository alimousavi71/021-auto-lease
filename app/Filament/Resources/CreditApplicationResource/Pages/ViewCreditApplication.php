<?php

namespace App\Filament\Resources\CreditApplicationResource\Pages;

use App\Filament\Resources\CreditApplicationResource;
use Filament\Actions;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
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
                                TextEntry::make('birthday')
                                    ->label('Date of Birth')
                                    ->date(),
                                TextEntry::make('social_security_number')
                                    ->label('Social Security Number'),
                                TextEntry::make('address')
                                    ->label('Address')
                                    ->columnSpan(2),
                            ]),
                    ]),

                Section::make('Housing Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('rent_or_own')
                                    ->label('Rent or Own'),
                                TextEntry::make('monthly_housing_payment')
                                    ->label('Monthly Housing Payment')
                                    ->money('USD'),
                                TextEntry::make('residence_duration')
                                    ->label('Residence Duration'),
                            ]),
                    ]),

                Section::make('Employment Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('employer_name')
                                    ->label('Employer Name'),
                                TextEntry::make('job_title')
                                    ->label('Job Title'),
                                TextEntry::make('employment_duration')
                                    ->label('Employment Duration'),
                                TextEntry::make('gross_monthly_income')
                                    ->label('Gross Monthly Income')
                                    ->money('USD'),
                                TextEntry::make('work_phone_number')
                                    ->label('Work Phone Number'),
                                TextEntry::make('work_address')
                                    ->label('Work Address'),
                                TextEntry::make('additional_income')
                                    ->label('Additional Income')
                                    ->columnSpan(2),
                            ]),
                    ]),

                Section::make('Application Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('applicant_type')
                                    ->label('Applicant Type')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'Primary applicant' => 'success',
                                        'Cosigner' => 'warning',
                                    }),
                                TextEntry::make('currently_working_with_nova_pro')
                                    ->label('Currently Working with 021 Auto Leasing')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'Yes' => 'success',
                                        'No' => 'danger',
                                    }),
                                TextEntry::make('credit_card_information')
                                    ->label('Credit Card Information')
                                    ->columnSpan(2),
                                TextEntry::make('employer_address')
                                    ->label('Employer Address')
                                    ->columnSpan(2),
                                TextEntry::make('employer_phone_number')
                                    ->label('Employer Phone Number'),
                            ]),
                    ]),

                Section::make('Documents')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('driver_license_front')
                                    ->label('Driver License Front')
                                    ->html()
                                    ->formatStateUsing(function ($state) {
                                        if (! $state) {
                                            return 'No file uploaded';
                                        }

                                        $filename = basename($state);

                                        return view('components.download-link', [
                                            'filename' => $filename,
                                            'path' => $state,
                                            'label' => 'Download Driver License Front',
                                        ])->render();
                                    }),
                                TextEntry::make('driver_license_back')
                                    ->label('Driver License Back')
                                    ->html()
                                    ->formatStateUsing(function ($state) {
                                        if (! $state) {
                                            return 'No file uploaded';
                                        }

                                        $filename = basename($state);

                                        return view('components.download-link', [
                                            'filename' => $filename,
                                            'path' => $state,
                                            'label' => 'Download Driver License Back',
                                        ])->render();
                                    }),
                                TextEntry::make('insurance_proof')
                                    ->label('Insurance Proof')
                                    ->html()
                                    ->formatStateUsing(function ($state) {
                                        if (! $state) {
                                            return 'No file uploaded';
                                        }

                                        $filename = basename($state);

                                        return view('components.download-link', [
                                            'filename' => $filename,
                                            'path' => $state,
                                            'label' => 'Download Insurance Proof',
                                        ])->render();
                                    }),
                            ]),
                    ]),

                Section::make('Signature')
                    ->schema([
                        TextEntry::make('signature')
                            ->label('Digital Signature')
                            ->html()
                            ->formatStateUsing(function ($state) {
                                if (! $state) {
                                    return 'No signature uploaded';
                                }

                                $filename = basename($state);

                                return view('components.download-link', [
                                    'filename' => $filename,
                                    'path' => $state,
                                    'label' => 'Download Signature',
                                ])->render();
                            }),
                    ]),

                Section::make('Application Status')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                IconEntry::make('is_seen')
                                    ->label('Seen Status')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-eye')
                                    ->falseIcon('heroicon-o-eye-slash')
                                    ->trueColor('success')
                                    ->falseColor('danger'),
                                TextEntry::make('created_at')
                                    ->label('Application Submitted')
                                    ->dateTime(),
                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime(),
                            ]),
                    ]),
            ]);
    }

    protected function afterMount(): void
    {
        // Mark as seen when viewed
        if (! $this->record->is_seen) {
            $this->record->update(['is_seen' => true]);
        }
    }
}
