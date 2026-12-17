<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->sortable(),
                ImageColumn::make('image')
                    ->disk('public')
                    ->square(),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('subtitle')->searchable(),
                TextColumn::make('location')->searchable(),
                TextColumn::make('category')->badge(),
                ToggleColumn::make('is_featured_home')->label('Home Page'),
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
