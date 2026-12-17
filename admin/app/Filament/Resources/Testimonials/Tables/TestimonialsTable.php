<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->sortable(),
                ImageColumn::make('avatar')->circular(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('role'),
                TextColumn::make('company')->searchable(),
                TextColumn::make('quote')->limit(50),
                TextColumn::make('rating')->badge(),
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
