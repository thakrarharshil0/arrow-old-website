<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. RESIDENTIAL CARE'),
                TextInput::make('subtitle')
                    ->maxLength(255)
                    ->placeholder('e.g. PROJECT IN GIFT CITY'),
                TextInput::make('category')
                    ->default('ARCHITECTURE')
                    ->maxLength(255),
                TextInput::make('location')
                    ->maxLength(255)
                    ->placeholder('e.g. Gift City, Gandhinagar'),
                FileUpload::make('image')
                    ->disk('public')
                    ->image()
                    ->directory('projects')
                    ->visibility('public')
                    ->imageEditor(),
                TextInput::make('client_name')
                    ->maxLength(255),
                TextInput::make('year')
                    ->maxLength(10)
                    ->placeholder('e.g. 2026'),
                Textarea::make('description')
                    ->rows(4)
                    ->columnSpanFull(),
                Toggle::make('is_featured_home')
                    ->label('Show on Home Page')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
