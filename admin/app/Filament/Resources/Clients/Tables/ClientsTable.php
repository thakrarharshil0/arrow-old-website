<?php

namespace App\Filament\Resources\Clients\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->sortable(),
                ImageColumn::make('logo')
                    ->disk('public')
                    ->square(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('category')->searchable(),
                TextColumn::make('icon_name')->badge(),
                TextColumn::make('row_position')->label('Row'),
                ToggleColumn::make('show_on_home')->label('On Home'),
                ToggleColumn::make('is_active'),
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
