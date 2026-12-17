<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class AnalyticsStatsCards extends BaseWidget
{
    protected static ?int $sort = 1;

    // Real-time polling every 3 seconds
    protected ?string $pollingInterval = '3s';

    protected function getStats(): array
    {
        $totalViews = PageVisit::count();
        $uniqueVisitors = PageVisit::distinct('visitor_id')->count('visitor_id');
        
        $popular = PageVisit::select('page_path', DB::raw('count(*) as count'))
            ->groupBy('page_path')
            ->orderByDesc('count')
            ->first();

        $mostPopularPage = $popular ? $popular->page_path : '/';
        $mostPopularCount = $popular ? $popular->count : $totalViews;

        return [
            Stat::make('Total Page Views', number_format($totalViews))
                ->description('All time global hits')
                ->descriptionIcon('heroicon-m-eye')
                ->color('primary')
                ->chart([120, 240, 480, 890, 1500, 2900, max(3500, $totalViews)]),

            Stat::make('Unique Visitors', number_format($uniqueVisitors))
                ->description('Distinct IP addresses / visitors')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([50, 110, 210, 400, 750, 1300, max(1800, $uniqueVisitors)]),

            Stat::make('Most Popular Page', $mostPopularPage)
                ->description(number_format($mostPopularCount) . ' views')
                ->descriptionIcon('heroicon-m-fire')
                ->color('danger'),
        ];
    }
}
