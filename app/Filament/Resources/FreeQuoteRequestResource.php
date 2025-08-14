<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FreeQuoteRequestResource\Pages;
use App\Models\FreeQuoteRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class FreeQuoteRequestResource extends Resource
{
    protected static ?string $model = FreeQuoteRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Applications';

    protected static ?int $navigationSort = 2;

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
                        Forms\Components\TextInput::make('zip_code')
                            ->required()
                            ->maxLength(10),
                    ])->columns(2),

                Forms\Components\Section::make('Vehicle Information')
                    ->schema([
                        Forms\Components\Select::make('car_id')
                            ->relationship('car', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Choose a vehicle...'),
                        Forms\Components\Toggle::make('know_vehicle')
                            ->label('Do you know which vehicle you want?')
                            ->helperText('Yes = Know vehicle, No = Prefer to speak to 021 Auto Leasing')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Financial Information')
                    ->schema([
                        Forms\Components\Select::make('credit_score')
                            ->options([
                                'Excellent (720+)' => 'Excellent (720+)',
                                'Good (690-719)' => 'Good (690-719)',
                                'Fair (630-689)' => 'Fair (630-689)',
                                'Poor (300-629)' => 'Poor (300-629)',
                                'I don\'t know' => 'I don\'t know',
                            ])
                            ->required(),
                        Forms\Components\Toggle::make('working_with_021_auto_leasing')
                            ->label('Are you currently working with 021 Auto Leasing?')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Purchase Details')
                    ->schema([
                        Forms\Components\Select::make('purchase_timeframe')
                            ->options([
                                'As soon as possible' => 'As soon as possible',
                                'Within 30 days' => 'Within 30 days',
                                'Within 60 days' => 'Within 60 days',
                                'Within 90 days' => 'Within 90 days',
                                'More than 90 days' => 'More than 90 days',
                            ])
                            ->required(),
                        Forms\Components\Toggle::make('trading_current_vehicle')
                            ->label('Are you trading in your current vehicle?')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Additional Information')
                    ->schema([
                        Forms\Components\Textarea::make('additional_information')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Admin Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_seen')
                            ->label('Mark as Seen')
                            ->helperText('Toggle this to mark the request as seen by admin')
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
                Tables\Columns\TextColumn::make('car.name')
                    ->label('Selected Car')
                    ->searchable()
                    ->placeholder('No car selected'),
                Tables\Columns\IconColumn::make('know_vehicle')
                    ->label('Knows Vehicle')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('warning'),
                Tables\Columns\TextColumn::make('credit_score')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Excellent (720+)' => 'success',
                        'Good (690-719)' => 'info',
                        'Fair (630-689)' => 'warning',
                        'Poor (300-629)' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('working_with_021_auto_leasing')
                    ->label('Working with 021 Auto Leasing')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('purchase_timeframe')
                    ->badge(),
                Tables\Columns\IconColumn::make('trading_current_vehicle')
                    ->label('Trading Vehicle')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('gray'),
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
                    ->placeholder('All Requests')
                    ->trueLabel('Seen Requests')
                    ->falseLabel('Unseen Requests'),
                Tables\Filters\SelectFilter::make('know_vehicle')
                    ->options([
                        '1' => 'Knows Vehicle',
                        '0' => 'Prefers to Speak to 021 Auto Leasing',
                    ]),
                Tables\Filters\SelectFilter::make('credit_score')
                    ->options([
                        'Excellent (720+)' => 'Excellent (720+)',
                        'Good (690-719)' => 'Good (690-719)',
                        'Fair (630-689)' => 'Fair (630-689)',
                        'Poor (300-629)' => 'Poor (300-629)',
                        'I don\'t know' => 'I don\'t know',
                    ]),
                Tables\Filters\SelectFilter::make('working_with_021_auto_leasing')
                    ->options([
                        '1' => 'Working with 021 Auto Leasing',
                        '0' => 'Not Working with 021 Auto Leasing',
                    ]),
                Tables\Filters\SelectFilter::make('purchase_timeframe')
                    ->options([
                        'As soon as possible' => 'As soon as possible',
                        'Within 30 days' => 'Within 30 days',
                        'Within 60 days' => 'Within 60 days',
                        'Within 90 days' => 'Within 90 days',
                        'More than 90 days' => 'More than 90 days',
                    ]),
                Tables\Filters\SelectFilter::make('trading_current_vehicle')
                    ->options([
                        '1' => 'Trading Vehicle',
                        '0' => 'Not Trading Vehicle',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->after(function (FreeQuoteRequest $record) {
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
                    ->action(function (FreeQuoteRequest $record) {
                        $record->update(['is_seen' => true]);
                    })
                    ->visible(fn (FreeQuoteRequest $record) => ! $record->is_seen),
                Tables\Actions\Action::make('mark_as_unseen')
                    ->label('Mark as Unseen')
                    ->icon('heroicon-o-eye-slash')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (FreeQuoteRequest $record) {
                        $record->update(['is_seen' => false]);
                    })
                    ->visible(fn (FreeQuoteRequest $record) => $record->is_seen),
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
            'index' => Pages\ListFreeQuoteRequests::route('/'),
            'create' => Pages\CreateFreeQuoteRequest::route('/create'),
            'view' => Pages\ViewFreeQuoteRequest::route('/{record}'),
            'edit' => Pages\EditFreeQuoteRequest::route('/{record}/edit'),
        ];
    }
}
