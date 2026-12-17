<?php

namespace App\Filament\Resources\ContactInquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactInquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('type')->badge()->color(fn (string $state): string => match ($state) {
                    'booking' => 'warning',
                    'inquiry' => 'info',
                    default => 'gray',
                }),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('project_type'),
                TextColumn::make('preferred_date')->date(),
                TextColumn::make('preferred_time'),
                SelectColumn::make('status')
                    ->options([
                        'New' => 'New',
                        'Contacted' => 'Contacted',
                        'In-Progress' => 'In-Progress',
                        'Closed' => 'Closed',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
