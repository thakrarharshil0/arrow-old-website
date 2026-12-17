<?php

namespace App\Filament\Resources\CareerJobs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CareerJobForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Senior Structural Engineer'),
                TextInput::make('slug')
                    ->unique(ignoreRecord: true)
                    ->placeholder('Auto-generated if empty'),
                TextInput::make('department')
                    ->placeholder('e.g. Structural Engineering, BIM & Modeling'),
                Select::make('job_type')
                    ->options([
                        'Full-Time' => 'Full-Time',
                        'Part-Time' => 'Part-Time',
                        'Contract' => 'Contract',
                        'Internship' => 'Internship',
                    ])
                    ->default('Full-Time'),
                Select::make('workplace_type')
                    ->options([
                        'On-Site' => 'On-Site',
                        'Hybrid' => 'Hybrid',
                        'Remote' => 'Remote',
                    ])
                    ->default('On-Site'),
                TextInput::make('location')
                    ->default('Ahmedabad, Gujarat'),
                TextInput::make('experience')
                    ->placeholder('e.g. 3 - 5 Years'),
                TextInput::make('salary_range')
                    ->placeholder('e.g. ₹6,00,000 - ₹10,00,000 PA'),
                DatePicker::make('deadline'),
                Textarea::make('description')
                    ->rows(4)
                    ->columnSpanFull(),
                Repeater::make('responsibilities')
                    ->simple(TextInput::make('item')->required())
                    ->columnSpanFull(),
                Repeater::make('requirements')
                    ->simple(TextInput::make('item')->required())
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
