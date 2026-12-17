<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use App\Models\CareerJob;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('career_job_id')
                    ->label('Applied Position')
                    ->relationship('careerJob', 'title')
                    ->searchable()
                    ->preload(),
                TextInput::make('job_title_applied')
                    ->required()
                    ->maxLength(255),
                TextInput::make('full_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                TextInput::make('total_experience')
                    ->placeholder('e.g. 4 Years'),
                TextInput::make('current_company'),
                TextInput::make('portfolio_url')
                    ->url(),
                TextInput::make('linkedin_url')
                    ->url(),
                FileUpload::make('resume_path')
                    ->label('Resume / CV')
                    ->directory('resumes')
                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->openable()
                    ->downloadable()
                    ->required(),
                Select::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Reviewing' => 'Reviewing',
                        'Shortlisted' => 'Shortlisted',
                        'Rejected' => 'Rejected',
                        'Hired' => 'Hired',
                    ])
                    ->default('Pending'),
                Textarea::make('cover_note')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('admin_notes')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('Internal interviewer or recruiter comments...'),
            ]);
    }
}
