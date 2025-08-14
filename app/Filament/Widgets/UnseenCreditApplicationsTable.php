<?php

namespace App\Filament\Widgets;

use App\Models\CreditApplication;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Collection;

class UnseenCreditApplicationsTable extends BaseWidget
{
    protected static ?string $heading = 'Unseen Credit Applications';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                CreditApplication::query()->where('is_seen', false)
            )
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('applicant_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Primary applicant' => 'success',
                        'Cosigner' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('employer_name')
                    ->label('Employer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('gross_monthly_income')
                    ->label('Income')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->url(fn (CreditApplication $record): string => route('filament.admin.resources.credit-applications.view', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('mark_as_seen')
                    ->label('Mark as Seen')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (CreditApplication $record) {
                        $record->update(['is_seen' => true]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('mark_as_seen')
                    ->label('Mark Selected as Seen')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {
                        $records->each(function ($record) {
                            $record->update(['is_seen' => true]);
                        });
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }
}
