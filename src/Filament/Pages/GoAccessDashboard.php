<?php

namespace SolutionForest\FilamentGoAccess\Filament\Pages;

use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use SolutionForest\FilamentGoAccess\GoAccessPlugin;
use SolutionForest\FilamentGoAccess\Support\Sites;

class GoAccessDashboard extends Page
{
    protected static ?string $slug = 'goaccess';

    protected static ?string $navigationLabel = 'GoAccess';

    protected static ?string $title = 'GoAccess Analytics';

    // getView() (instance) is overridden instead of redeclaring the $view
    // property, whose static-ness differs between Filament v4 and v5.
    public function getView(): string
    {
        return 'filament-goaccess::pages.dashboard';
    }

    /** Active site id. */
    public ?string $site = null;

    /** Range preset: today | 7d | 30d | all | custom. */
    public string $range = '7d';

    public ?string $customFrom = null;

    public ?string $customTo = null;

    public function mount(): void
    {
        $this->site = Sites::defaultId();
        $this->range = (string) config('filament-goaccess.default_range', '7d');
    }

    // --- Navigation (static getters are compatible across Filament v4 & v5) ---

    public static function getNavigationIcon(): ?string
    {
        return static::plugin()?->getNavigationIcon()
            ?? config('filament-goaccess.navigation.icon', 'heroicon-o-chart-bar');
    }

    public static function getNavigationGroup(): ?string
    {
        return static::plugin()?->getNavigationGroup()
            ?? config('filament-goaccess.navigation.group', 'Analytics');
    }

    public static function getNavigationSort(): ?int
    {
        return static::plugin()?->getNavigationSort()
            ?? config('filament-goaccess.navigation.sort', 50);
    }

    // --- Filter helpers consumed by the Blade view ---

    /**
     * @return array<string, string>
     */
    public function getSiteOptions(): array
    {
        return Sites::options()->all();
    }

    /**
     * @return array<string, string>
     */
    public function getRangeOptions(): array
    {
        return [
            'today' => 'Today',
            '7d' => 'Last 7 days',
            '30d' => 'Last 30 days',
            'all' => 'All time',
            'custom' => 'Custom range',
        ];
    }

    public function resolvedFrom(): ?CarbonImmutable
    {
        return match ($this->range) {
            'today' => CarbonImmutable::today(),
            '7d' => CarbonImmutable::today()->subDays(6),
            '30d' => CarbonImmutable::today()->subDays(29),
            'custom' => $this->parse($this->customFrom),
            default => null,
        };
    }

    public function resolvedTo(): ?CarbonImmutable
    {
        return match ($this->range) {
            'today' => CarbonImmutable::today(),
            'custom' => $this->parse($this->customTo),
            default => null,
        };
    }

    /**
     * Props handed to every widget, plus a key fragment so changing filters
     * remounts the widgets with fresh data (version-robust reactivity).
     *
     * @return array<string, mixed>
     */
    public function widgetProps(): array
    {
        $from = $this->resolvedFrom();
        $to = $this->resolvedTo();

        return [
            'site' => $this->site,
            'from' => $from?->toDateString(),
            'to' => $to?->toDateString(),
        ];
    }

    public function widgetKey(string $name): string
    {
        $props = $this->widgetProps();

        return implode('-', [$name, $props['site'] ?? 'default', $props['from'] ?? '', $props['to'] ?? '']);
    }

    protected function parse(?string $value): ?CarbonImmutable
    {
        if (empty($value)) {
            return null;
        }

        try {
            return CarbonImmutable::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    protected static function plugin(): ?GoAccessPlugin
    {
        try {
            return GoAccessPlugin::get();
        } catch (\Throwable) {
            return null;
        }
    }
}
