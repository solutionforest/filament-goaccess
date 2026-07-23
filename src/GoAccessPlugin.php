<?php

namespace SolutionForest\FilamentGoAccess;

use Filament\Contracts\Plugin;
use Filament\Panel;
use SolutionForest\FilamentGoAccess\Filament\Pages\GoAccessDashboard;

class GoAccessPlugin implements Plugin
{
    protected ?string $navigationGroup = null;

    protected ?int $navigationSort = null;

    protected ?string $navigationIcon = null;

    public function getId(): string
    {
        return 'filament-goaccess';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function register(Panel $panel): void
    {
        $panel->pages([
            GoAccessDashboard::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public function navigationGroup(?string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function navigationIcon(?string $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup ?? config('filament-goaccess.navigation.group', 'Analytics');
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort ?? config('filament-goaccess.navigation.sort', 50);
    }

    public function getNavigationIcon(): ?string
    {
        return $this->navigationIcon ?? config('filament-goaccess.navigation.icon', 'heroicon-o-chart-bar');
    }
}
