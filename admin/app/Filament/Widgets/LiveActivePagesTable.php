<?php

namespace App\Filament\Widgets;

use App\Models\PageAnalyticsSummary;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class LiveActivePagesTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    // Real-time polling every 3 seconds for active users and visits
    protected ?string $pollingInterval = '3s';

    public function table(Table $table): Table
    {
        // Real-time active users: users active within the last 5 minutes (or latest visits if testing)
        $fiveMinutesAgo = now()->subMinutes(5);
        
        $hasRecent = PageAnalyticsSummary::where('created_at', '>=', $fiveMinutesAgo)->exists();

        $query = PageAnalyticsSummary::query()
            ->select('page_path', DB::raw('count(distinct visitor_id) as active_users_online'))
            ->groupBy('page_path')
            ->orderByDesc('active_users_online');

        if ($hasRecent) {
            $query->where('created_at', '>=', $fiveMinutesAgo);
        }

        return $table
            ->heading('Live Active Pages')
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('page_path')
                    ->label('Current Page')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('active_users_online')
                    ->label('Active Users Online')
                    ->badge()
                    ->color('success')
                    ->sortable(),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(10);
    }
}
