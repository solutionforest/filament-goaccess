<?php

namespace SolutionForest\FilamentGoAccess\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use SolutionForest\FilamentGoAccess\Filament\Widgets\Concerns\InteractsWithGoAccess;

class SummaryStatsWidget extends StatsOverviewWidget
{
    use InteractsWithGoAccess;

    public function getPollingInterval(): ?string
    {
        return $this->pollingInterval();
    }

    protected function getStats(): array
    {
        $report = $this->report();

        if (! $report->isAvailable()) {
            return [
                Stat::make('GoAccess', 'No data')
                    ->description($report->error())
                    ->color('gray'),
            ];
        }

        $g = $report->general();
        $failedPercent = $g->totalRequests > 0
            ? round($g->failedRequests / $g->totalRequests * 100, 1)
            : 0;

        return [
            Stat::make('Unique visitors', Number::format($g->uniqueVisitors))
                ->description('Distinct hosts')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Requests', Number::format($g->totalRequests))
                ->description('Hits in selected range')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Bandwidth', Number::fileSize($g->bandwidth))
                ->description('Transferred')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('info'),

            Stat::make('Not found (404)', Number::format($g->notFound))
                ->description('Missing resources')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($g->notFound > 0 ? 'warning' : 'gray'),

            Stat::make('Failed requests', Number::format($g->failedRequests))
                ->description($failedPercent.'% of total')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color($failedPercent > 5 ? 'danger' : 'gray'),
        ];
    }
}
