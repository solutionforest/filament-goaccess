<?php

namespace SolutionForest\FilamentGoAccess\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SolutionForest\FilamentGoAccess\GoAccessServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        // Filament splits its packages differently across v4/v5 (e.g. Schemas
        // only exists in v5), so filter to whatever is actually installed.
        $providers = array_filter([
            \BladeUI\Icons\BladeIconsServiceProvider::class,
            \BladeUI\Heroicons\BladeHeroiconsServiceProvider::class,
            \Livewire\LivewireServiceProvider::class,
            \Filament\Support\SupportServiceProvider::class,
            \Filament\Actions\ActionsServiceProvider::class,
            \Filament\Schemas\SchemasServiceProvider::class,
            \Filament\Forms\FormsServiceProvider::class,
            \Filament\Infolists\InfolistsServiceProvider::class,
            \Filament\Notifications\NotificationsServiceProvider::class,
            \Filament\Tables\TablesServiceProvider::class,
            \Filament\Widgets\WidgetsServiceProvider::class,
            \Filament\FilamentServiceProvider::class,
        ], 'class_exists');

        return [
            ...$providers,
            GoAccessServiceProvider::class,
            \SolutionForest\FilamentGoAccess\Tests\TestPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cache.default', 'array');
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Livewire's validation support reads the shared "errors" bag while
        // rendering; provide an empty one so nested-widget render tests work.
        view()->share('errors', new \Illuminate\Support\ViewErrorBag);
    }

    /**
     * Point the "default" site at the committed JSON fixture.
     */
    protected function useFixtureReport(?string $jsonPath = null): string
    {
        $path = $jsonPath ?? $this->fixturePath('data.json');

        config()->set('filament-goaccess.sites.default.json_path', $path);

        return $path;
    }

    protected function fixturePath(string $file): string
    {
        return __DIR__.'/fixtures/'.$file;
    }
}
