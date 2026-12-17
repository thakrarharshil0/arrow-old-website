<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. SHILP GROUP'),
                TextInput::make('category')
                    ->maxLength(255)
                    ->placeholder('e.g. Real Estate Developers'),
                FileUpload::make('logo')
                    ->disk('public')
                    ->image()
                    ->directory('clients')
                    ->visibility('public'),
                TextInput::make('icon_name')
                    ->placeholder('e.g. Building2, Landmark, Layers, Factory, Cpu'),
                TextInput::make('website_url')
                    ->url()
                    ->placeholder('https://...'),
                Select::make('row_position')
                    ->options([
                        1 => 'Row 1 (Left to Right Marquee)',
                        2 => 'Row 2 (Right to Left Marquee)',
                    ])
                    ->default(1),
                Toggle::make('show_on_home')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
