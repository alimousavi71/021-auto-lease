<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CreditApplicationResource\Pages;
use App\Models\CreditApplication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class CreditApplicationResource extends Resource
{
    protected static ?string $model = CreditApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Applications';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('last_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('phone_number')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                        Forms\Components\DatePicker::make('birthday')
                            ->required(),
                        Forms\Components\TextInput::make('social_security_number')
                            ->required()
                            ->maxLength(20),
                        Forms\Components\TextInput::make('address')
                            ->required()
                            ->maxLength(500),
                    ])->columns(2),

                Forms\Components\Section::make('Housing Information')
                    ->schema([
                        Forms\Components\Select::make('rent_or_own')
                            ->options([
                                'Rent' => 'Rent',
                                'Own' => 'Own',
                                'Living with parents/friends' => 'Living with parents/friends',
                                'Other' => 'Other',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('monthly_housing_payment')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->minValue(0),
                        Forms\Components\TextInput::make('residence_duration')
                            ->required()
                            ->maxLength(100),
                    ])->columns(3),

                Forms\Components\Section::make('Employment Information')
                    ->schema([
                        Forms\Components\TextInput::make('employer_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('job_title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('employment_duration')
                            ->required()
                            ->maxLength(100),
                        Forms\Components\TextInput::make('gross_monthly_income')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->minValue(0),
                        Forms\Components\TextInput::make('work_phone_number')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                        Forms\Components\TextInput::make('work_address')
                            ->required()
                            ->maxLength(500),
                        Forms\Components\Textarea::make('additional_income')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Application Details')
                    ->schema([
                        Forms\Components\Select::make('applicant_type')
                            ->options([
                                'Primary applicant' => 'Primary applicant',
                                'Cosigner' => 'Cosigner',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('credit_card_information')
                            ->required()
                            ->maxLength(500),
                        Forms\Components\Select::make('currently_working_with_nova_pro')
                            ->options([
                                'Yes' => 'Yes',
                                'No' => 'No',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('employer_address')
                            ->required()
                            ->maxLength(500),
                        Forms\Components\TextInput::make('employer_phone_number')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                    ])->columns(2),

                Forms\Components\Section::make('Documents')
                    ->schema([
                        Forms\Components\FileUpload::make('driver_license_front')
                            ->label('Driver License Front')
                            ->directory('credit-applications/driver-licenses')
                            ->visibility('private')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(2048),
                        Forms\Components\FileUpload::make('driver_license_back')
                            ->label('Driver License Back')
                            ->directory('credit-applications/driver-licenses')
                            ->visibility('private')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(2048),
                        Forms\Components\FileUpload::make('insurance_proof')
                            ->label('Insurance Proof')
                            ->directory('credit-applications/insurance')
                            ->visibility('private')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(2048),
                    ])->columns(3),

                Forms\Components\Section::make('Signature')
                    ->schema([
                        Forms\Components\Textarea::make('signature')
                            ->required()
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Admin Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_seen')
                            ->label('Mark as Seen')
                            ->helperText('Toggle this to mark the application as seen by admin')
                            ->default(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('first_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('applicant_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Primary applicant' => 'success',
                        'Cosigner' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('employer_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('gross_monthly_income')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_seen')
                    ->label('Seen')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye')
                    ->falseIcon('heroicon-o-eye-slash')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_seen')
                    ->label('Seen Status')
                    ->placeholder('All Applications')
                    ->trueLabel('Seen Applications')
                    ->falseLabel('Unseen Applications'),
                Tables\Filters\SelectFilter::make('applicant_type')
                    ->options([
                        'Primary applicant' => 'Primary applicant',
                        'Cosigner' => 'Cosigner',
                    ]),
                Tables\Filters\SelectFilter::make('rent_or_own')
                    ->options([
                        'Rent' => 'Rent',
                        'Own' => 'Own',
                        'Living with parents/friends' => 'Living with parents/friends',
                        'Other' => 'Other',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->after(function (CreditApplication $record) {
                        // Mark as seen when viewed
                        if (! $record->is_seen) {
                            $record->update(['is_seen' => true]);
                        }
                    }),
                Tables\Actions\Action::make('mark_as_seen')
                    ->label('Mark as Seen')
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (CreditApplication $record) {
                        $record->update(['is_seen' => true]);
                    })
                    ->visible(fn (CreditApplication $record) => ! $record->is_seen),
                Tables\Actions\Action::make('mark_as_unseen')
                    ->label('Mark as Unseen')
                    ->icon('heroicon-o-eye-slash')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (CreditApplication $record) {
                        $record->update(['is_seen' => false]);
                    })
                    ->visible(fn (CreditApplication $record) => $record->is_seen),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('mark_as_seen')
                        ->label('Mark as Seen')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update(['is_seen' => true]);
                            });
                        }),
                    Tables\Actions\BulkAction::make('mark_as_unseen')
                        ->label('Mark as Unseen')
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each(function ($record) {
                                $record->update(['is_seen' => false]);
                            });
                        }),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCreditApplications::route('/'),
            'create' => Pages\CreateCreditApplication::route('/create'),
            'view' => Pages\ViewCreditApplication::route('/{record}'),
            'edit' => Pages\EditCreditApplication::route('/{record}/edit'),
        ];
    }
}
