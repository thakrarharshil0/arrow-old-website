<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Lester Walsh'),
                TextInput::make('role')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Project Director'),
                TextInput::make('company')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Shilp Infrastructure'),
                FileUpload::make('avatar')
                    ->image()
                    ->avatar()
                    ->directory('testimonials'),
                Select::make('rating')
                    ->options([
                        5 => '⭐⭐⭐⭐⭐ (5 Stars)',
                        4 => '⭐⭐⭐⭐ (4 Stars)',
                        3 => '⭐⭐⭐ (3 Stars)',
                    ])
                    ->default(5),
                Textarea::make('quote')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder('Client review or feedback...'),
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
