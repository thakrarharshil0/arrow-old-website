<?php

namespace App\Filament\Resources\CareerJobs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CareerJobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->sortable(),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('department')->searchable()->badge(),
                TextColumn::make('job_type')->badge(),
                TextColumn::make('location'),
                TextColumn::make('experience'),
                ToggleColumn::make('is_active'),
                TextColumn::make('deadline')->date(),
            ])
            ->defaultSort('sort_order', 'asc')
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
