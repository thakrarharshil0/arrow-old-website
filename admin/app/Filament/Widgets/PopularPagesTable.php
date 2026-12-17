<?php

namespace App\Filament\Widgets;

use App\Models\PageAnalyticsSummary;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class PopularPagesTable extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    // Real-time polling every 5 seconds
    protected ?string $pollingInterval = '5s';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Popular Pages Table')
            ->query(
                PageAnalyticsSummary::query()
                    ->select('page_path', DB::raw('count(*) as total_views'))
                    ->groupBy('page_path')
                    ->orderByDesc('total_views')
            )
            ->columns([
                Tables\Columns\TextColumn::make('page_path')
                    ->label('Page Path')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('total_views')
                    ->label('Total Views')
                    ->sortable()
                    ->badge()
                    ->color('primary'),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(10);
    }
}
