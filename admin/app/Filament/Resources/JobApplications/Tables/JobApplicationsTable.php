<?php

namespace App\Filament\Resources\JobApplications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JobApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Applied Date')->dateTime()->sortable(),
                TextColumn::make('full_name')->searchable()->sortable(),
                TextColumn::make('job_title_applied')->searchable()->badge(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('total_experience'),
                TextColumn::make('resume_path')
                    ->label('Resume')
                    ->formatStateUsing(fn () => 'View / Download')
                    ->url(fn ($record) => asset('storage/' . $record->resume_path), true),
                SelectColumn::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Reviewing' => 'Reviewing',
                        'Shortlisted' => 'Shortlisted',
                        'Rejected' => 'Rejected',
                        'Hired' => 'Hired',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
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
