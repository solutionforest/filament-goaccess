<?php

use SolutionForest\FilamentGoAccess\Filament\Pages\GoAccessDashboard;
use SolutionForest\FilamentGoAccess\Filament\Widgets\NotFoundWidget;
use SolutionForest\FilamentGoAccess\Filament\Widgets\SummaryStatsWidget;
use SolutionForest\FilamentGoAccess\Filament\Widgets\TopRequestsWidget;

beforeEach(function () {
    $this->useFixtureReport();
});

it('mounts the dashboard page with configured defaults', function () {
    config()->set('filament-goaccess.default_range', '30d');

    $page = new GoAccessDashboard;
    $page->mount();

    expect($page->site)->toBe('default')
        ->and($page->range)->toBe('30d')
        ->and($page->getView())->toBe('filament-goaccess::pages.dashboard')
        ->and($page->getRangeOptions())->toHaveKey('custom')
        ->and($page->getSiteOptions())->toBe(['default' => 'Default site']);
});

it('resolves widget props and keys from the active filter', function () {
    $page = new GoAccessDashboard;
    $page->mount();
    $page->range = 'custom';
    $page->customFrom = '2024-01-14';
    $page->customTo = '2024-01-16';

    $props = $page->widgetProps();

    expect($props)->toBe(['site' => 'default', 'from' => '2024-01-14', 'to' => '2024-01-16'])
        ->and($page->widgetKey('summary'))->toBe('summary-default-2024-01-14-2024-01-16');

    $page->range = 'all';
    expect($page->widgetProps())->toBe(['site' => 'default', 'from' => null, 'to' => null]);
});

it('builds summary stats from the fixture report', function () {
    $widget = new SummaryStatsWidget;
    $widget->site = 'default';

    $stats = (fn () => $this->getStats())->call($widget);

    // Stat's value is accessible via its public getValue()/getLabel() helpers.
    $labels = array_map(fn ($s) => $s->getLabel(), $stats);

    expect($labels)->toContain('Unique visitors')
        ->and($labels)->toContain('Not found (404)');
});

it('ranks panel-table rows and scopes them to the window', function () {
    $widget = new TopRequestsWidget;
    $widget->site = 'default';

    expect($widget->panelLabel())->toBe('Top requests')
        ->and($widget->isAvailable())->toBeTrue()
        ->and($widget->getRows()->first()->data)->toBe('/')
        ->and($widget->getRows()->first()->hits)->toBe(300);
});

it('scopes the not-found panel and reports empty state gracefully', function () {
    config()->set('filament-goaccess.sites.default.json_path', '/tmp/missing-'.uniqid().'.json');

    $widget = new NotFoundWidget;
    $widget->site = 'default';

    expect($widget->isAvailable())->toBeFalse()
        ->and($widget->getRows())->toBeEmpty();
});
