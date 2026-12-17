<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Astra Global'),
                TextInput::make('subtitle')
                    ->maxLength(255)
                    ->placeholder('e.g. STRUCTURES THAT INSPIRE'),
                TextInput::make('tagline')
                    ->default('Designing Stronger Tomorrow')
                    ->maxLength(255),
                TextInput::make('location')
                    ->maxLength(255)
                    ->placeholder('e.g. Innovation District'),
                FileUpload::make('image')
                    ->disk('public')
                    ->image()
                    ->directory('hero-slides')
                    ->visibility('public')
                    ->imageEditor(),
                TextInput::make('video_url')
                    ->url()
                    ->placeholder('https://...'),
                TextInput::make('cta_text')
                    ->placeholder('e.g. Explore Projects'),
                TextInput::make('cta_link')
                    ->placeholder('e.g. /projects'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
