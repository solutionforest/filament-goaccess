<?php

namespace SolutionForest\FilamentGoAccess\Filament\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Collection;
use SolutionForest\FilamentGoAccess\Data\PanelRow;
use SolutionForest\FilamentGoAccess\Filament\Widgets\Concerns\InteractsWithGoAccess;

/**
 * Renders any GoAccess table panel (requests, not_found, hosts, browsers, ...)
 * as a native Filament table via custom-data records. Subclasses set the panel
 * key + labels.
 */
class PanelTableWidget extends TableWidget
{
    use InteractsWithGoAccess;

    /** GoAccess panel key. */
    protected static string $panel = 'requests';

    /** Card heading. */
    protected static string $label = 'Requests';

    /** Header for the first (value) column. */
    protected static string $valueLabel = 'Request';

    /** Max rows to show. */
    protected static int $limit = 15;

    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): Collection => $this->records())
            ->columns([
                TextColumn::make('data')
                    ->label(static::$valueLabel)
                    ->wrap()
                    ->limit(60)
                    ->tooltip(fn ($state) => $state)
                    ->weight('medium'),
                TextColumn::make('hits')
                    ->label('Hits')
                    ->numeric()
                    ->alignEnd()
                    ->sortable(),
                TextColumn::make('visitors')
                    ->label('Visitors')
                    ->numeric()
                    ->alignEnd()
                    ->color('gray'),
            ])
            ->heading(static::$label)
            ->paginated(false)
            ->poll($this->pollingInterval())
            ->emptyStateHeading($this->report()->error() ?? 'No data yet')
            ->emptyStateDescription($this->report()->isAvailable() ? 'No rows for this panel.' : 'Run `php artisan goaccess:generate`.')
            ->emptyStateIcon('heroicon-o-inbox');
    }

    public function panelLabel(): string
    {
        return static::$label;
    }

    public function isAvailable(): bool
    {
        return $this->report()->isAvailable();
    }

    /**
     * Ranked panel rows (top N by hits).
     *
     * @return Collection<int, PanelRow>
     */
    public function getRows(): Collection
    {
        return $this->report()
            ->panel(static::$panel)
            ->sortByDesc(fn (PanelRow $r) => $r->hits)
            ->take(static::$limit)
            ->values();
    }

    /**
     * Panel rows shaped as keyed arrays for the custom-data table.
     *
     * @return Collection<int, array<string, mixed>>
     */
    protected function records(): Collection
    {
        return $this->getRows()->mapWithKeys(fn (PanelRow $r, int $i) => [
            $i => [
                'id' => $i,
                'data' => $r->data !== '' ? $r->data : '—',
                'hits' => $r->hits,
                'visitors' => $r->visitors,
            ],
        ]);
    }
}
