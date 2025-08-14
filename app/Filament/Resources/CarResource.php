<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarResource\Pages;
use App\Models\Car;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CarResource extends Resource
{
    protected static ?string $model = Car::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Cars';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Car Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('2024 BMW X5'),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Auto-generated from car name'),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->maxLength(1000)
                            ->placeholder('Detailed description of the car...'),

                        Forms\Components\Select::make('condition')
                            ->label('Condition')
                            ->options([
                                'New' => 'New',
                                'Used' => 'Used',
                                'Certified Pre-Owned' => 'Certified Pre-Owned',
                            ])
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Vehicle Details')
                    ->schema([
                        Forms\Components\TextInput::make('stock_number')
                            ->label('Stock Number')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50),

                        Forms\Components\TextInput::make('vin_number')
                            ->label('VIN Number')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(17),

                        Forms\Components\TextInput::make('year')
                            ->label('Year')
                            ->required()
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y') + 1),

                        Forms\Components\TextInput::make('color')
                            ->label('Color')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Blue,Gray'),
                    ])->columns(2),

                Forms\Components\Section::make('Specifications')
                    ->schema([
                        Forms\Components\TextInput::make('seats')
                            ->label('Seats')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(20),

                        Forms\Components\TextInput::make('doors')
                            ->label('Doors')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),

                        Forms\Components\TextInput::make('cylinders')
                            ->label('Cylinders')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(16),

                        Forms\Components\TextInput::make('engine_size')
                            ->label('Engine Size (L)')
                            ->required()
                            ->numeric()
                            ->step(0.1)
                            ->minValue(0)
                            ->maxValue(20),

                        Forms\Components\Select::make('fuel_type')
                            ->label('Fuel Type')
                            ->options([
                                'Petrol' => 'Petrol',
                                'Diesel' => 'Diesel',
                                'Electric' => 'Electric',
                                'Hybrid' => 'Hybrid',
                                'Plug-in Hybrid' => 'Plug-in Hybrid',
                            ])
                            ->required(),

                        Forms\Components\Select::make('transmission')
                            ->label('Transmission')
                            ->options([
                                'Auto' => 'Automatic',
                                'Manual' => 'Manual',
                                'CVT' => 'CVT',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('drive_type')
                            ->label('Drive Type')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('AWD - All-wheel drive'),
                    ])->columns(3),

                Forms\Components\Section::make('Performance')
                    ->schema([
                        Forms\Components\TextInput::make('city_mpg')
                            ->label('City MPG')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(200),

                        Forms\Components\TextInput::make('highway_mpg')
                            ->label('Highway MPG')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(200),
                    ])->columns(2),

                Forms\Components\Section::make('Pricing Information')
                    ->schema([
                        Forms\Components\TextInput::make('dealer_price')
                            ->label('Dealer Price ($)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),

                        Forms\Components\TextInput::make('monthly_payment')
                            ->label('Monthly Payment ($)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),

                        Forms\Components\TextInput::make('due_at_signing')
                            ->label('Due at Signing ($)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0),

                        Forms\Components\TextInput::make('term_months')
                            ->label('Term (Months)')
                            ->required()
                            ->numeric()
                            ->minValue(12)
                            ->maxValue(84),

                        Forms\Components\TextInput::make('miles_per_year')
                            ->label('Miles per Year')
                            ->required()
                            ->numeric()
                            ->minValue(1000)
                            ->maxValue(50000),
                    ])->columns(2),

                Forms\Components\Section::make('Car Photos')
                    ->schema([
                        Forms\Components\Repeater::make('images')
                            ->relationship('images')
                            ->schema([
                                Forms\Components\FileUpload::make('image_path')
                                    ->label('Car Image')
                                    ->image()
                                    ->imageEditor()
                                    ->imageResizeMode('cover')
                                    ->imageCropAspectRatio('16:9')
                                    ->directory('car-images')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048) // 2MB max
                                    ->required()
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('alt_text')
                                    ->label('Alt Text')
                                    ->maxLength(255)
                                    ->placeholder('Car description for accessibility'),

                                Forms\Components\Toggle::make('is_primary')
                                    ->label('Primary Image')
                                    ->default(false)
                                    ->helperText('This will be the main image for the car'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['alt_text'] ?? 'Car Image')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Features')
                    ->schema([
                        Forms\Components\CheckboxList::make('features')
                            ->label('Car Features')
                            ->relationship('features', 'name')
                            ->searchable()
                            ->bulkToggleable()
                            ->columns(3),
                    ]),

                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('primaryImageSingle.image_path')
                    ->label('Image')
                    ->disk('public')
                    ->size(60)
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Car Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('condition')
                    ->label('Condition')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'New' => 'success',
                        'Used' => 'warning',
                        'Certified Pre-Owned' => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('year')
                    ->label('Year')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock_number')
                    ->label('Stock #')
                    ->searchable(),

                Tables\Columns\TextColumn::make('monthly_payment')
                    ->label('Monthly Payment')
                    ->money('USD')
                    ->sortable(),

                Tables\Columns\TextColumn::make('images_count')
                    ->label('Photos')
                    ->counts('images')
                    ->sortable(),

                Tables\Columns\TextColumn::make('features_count')
                    ->label('Features')
                    ->counts('features')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('condition')
                    ->options([
                        'New' => 'New',
                        'Used' => 'Used',
                        'Certified Pre-Owned' => 'Certified Pre-Owned',
                    ]),

                Tables\Filters\SelectFilter::make('fuel_type')
                    ->options([
                        'Petrol' => 'Petrol',
                        'Diesel' => 'Diesel',
                        'Electric' => 'Electric',
                        'Hybrid' => 'Hybrid',
                        'Plug-in Hybrid' => 'Plug-in Hybrid',
                    ]),

                Tables\Filters\Filter::make('price_range')
                    ->form([
                        Forms\Components\TextInput::make('min_price')
                            ->label('Min Monthly Payment')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('max_price')
                            ->label('Max Monthly Payment')
                            ->numeric()
                            ->prefix('$'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min_price'],
                                fn (Builder $query, $price): Builder => $query->where('monthly_payment', '>=', $price),
                            )
                            ->when(
                                $data['max_price'],
                                fn (Builder $query, $price): Builder => $query->where('monthly_payment', '<=', $price),
                            );
                    }),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListCars::route('/'),
            'create' => Pages\CreateCar::route('/create'),
            'edit' => Pages\EditCar::route('/{record}/edit'),
        ];
    }
}
