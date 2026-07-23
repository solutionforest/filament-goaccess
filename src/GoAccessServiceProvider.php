<?php

namespace SolutionForest\FilamentGoAccess;

use SolutionForest\FilamentGoAccess\Commands\GenerateReportCommand;
use SolutionForest\FilamentGoAccess\Support\GoAccessRunner;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class GoAccessServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-goaccess';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews('filament-goaccess')
            ->hasCommand(GenerateReportCommand::class);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(GoAccessRunner::class);
    }
}
