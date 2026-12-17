<?php

namespace App\Filament\Resources\ContactInquiries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactInquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->options([
                        'booking' => 'Session Booking / Consultation',
                        'inquiry' => 'General Inquiry / Message',
                    ])
                    ->default('booking')
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->maxLength(255),
                TextInput::make('project_type')
                    ->placeholder('e.g. High-Rise Residential, Industrial PEB'),
                DatePicker::make('preferred_date'),
                TextInput::make('preferred_time')
                    ->placeholder('e.g. 11:00 AM'),
                Select::make('status')
                    ->options([
                        'New' => 'New',
                        'Contacted' => 'Contacted',
                        'In-Progress' => 'In-Progress',
                        'Closed' => 'Closed',
                    ])
                    ->default('New'),
                Textarea::make('message')
                    ->rows(4)
                    ->columnSpanFull(),
                Textarea::make('admin_notes')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('Internal notes on call / client followup...'),
            ]);
    }
}
