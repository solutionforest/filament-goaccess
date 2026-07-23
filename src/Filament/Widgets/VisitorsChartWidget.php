<?php

namespace SolutionForest\FilamentGoAccess\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use SolutionForest\FilamentGoAccess\Data\VisitorPoint;
use SolutionForest\FilamentGoAccess\Filament\Widgets\Concerns\InteractsWithGoAccess;

class VisitorsChartWidget extends ChartWidget
{
    use InteractsWithGoAccess;

    public function getHeading(): ?string
    {
        return 'Traffic over time';
    }

    public function getPollingInterval(): ?string
    {
        return $this->pollingInterval();
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $points = $this->report()->visitors();

        $labels = $points->map(fn (VisitorPoint $p) => $p->date?->format('M j') ?? $p->label)->all();

        return [
            'datasets' => [
                [
                    'label' => 'Hits',
                    'data' => $points->map(fn (VisitorPoint $p) => $p->hits)->all(),
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Visitors',
                    'data' => $points->map(fn (VisitorPoint $p) => $p->visitors)->all(),
                    'borderColor' => 'rgba(16, 185, 129, 1)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
