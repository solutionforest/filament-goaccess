<?php

namespace SolutionForest\FilamentGoAccess\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use SolutionForest\FilamentGoAccess\Filament\Widgets\Concerns\InteractsWithGoAccess;

class StatusCodesChartWidget extends ChartWidget
{
    use InteractsWithGoAccess;

    public function getHeading(): ?string
    {
        return 'Status codes';
    }

    public function getPollingInterval(): ?string
    {
        return $this->pollingInterval();
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $codes = $this->report()->statusCodes();

        $palette = [
            '2xx' => 'rgba(16, 185, 129, 0.85)',   // green
            '3xx' => 'rgba(59, 130, 246, 0.85)',   // blue
            '4xx' => 'rgba(245, 158, 11, 0.85)',   // amber
            '5xx' => 'rgba(239, 68, 68, 0.85)',    // red
            '1xx' => 'rgba(139, 92, 246, 0.85)',   // violet
        ];

        return [
            'datasets' => [
                [
                    'data' => array_values($codes),
                    'backgroundColor' => array_map(
                        fn (string $k) => $palette[$k] ?? 'rgba(107, 114, 128, 0.85)',
                        array_keys($codes),
                    ),
                ],
            ],
            'labels' => array_keys($codes),
        ];
    }
}
