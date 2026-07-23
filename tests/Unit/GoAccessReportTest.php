<?php

use Carbon\CarbonImmutable;
use SolutionForest\FilamentGoAccess\Support\GoAccessReport;

beforeEach(function () {
    $this->useFixtureReport();
});

it('parses the general summary panel', function () {
    $report = GoAccessReport::forSite('default');

    expect($report->isAvailable())->toBeTrue();

    $general = $report->general();

    expect($general->totalRequests)->toBe(1000)
        ->and($general->uniqueVisitors)->toBe(220)
        ->and($general->failedRequests)->toBe(60)
        ->and($general->notFound)->toBe(34)
        ->and($general->bandwidth)->toBe(78500000);
});

it('parses the visitors time series in ascending date order', function () {
    $points = GoAccessReport::forSite('default')->visitors();

    expect($points)->toHaveCount(7)
        ->and($points->first()->date->toDateString())->toBe('2024-01-10')
        ->and($points->last()->date->toDateString())->toBe('2024-01-16')
        ->and($points->sum(fn ($p) => $p->hits))->toBe(1000);
});

it('groups status codes into buckets', function () {
    $codes = GoAccessReport::forSite('default')->statusCodes();

    expect($codes)->toBe([
        '2xx' => 820,
        '3xx' => 80,
        '4xx' => 34,
        '5xx' => 26,
    ]);
});

it('ranks table panels and exposes row metrics', function () {
    $rows = GoAccessReport::forSite('default')
        ->panel('requests')
        ->sortByDesc(fn ($r) => $r->hits)
        ->values();

    expect($rows->first()->data)->toBe('/')
        ->and($rows->first()->hits)->toBe(300)
        ->and($rows->first()->method)->toBe('GET');
});

it('slices the summary and series to a date window', function () {
    $report = GoAccessReport::forSite('default')->withinRange(
        CarbonImmutable::parse('2024-01-14'),
        CarbonImmutable::parse('2024-01-16'),
    );

    expect($report->visitors())->toHaveCount(3)
        ->and($report->general()->totalRequests)->toBe(500)   // 160 + 180 + 160
        ->and($report->general()->uniqueVisitors)->toBe(108); // 36 + 40 + 32
});

it('zeroes the summary tiles when the window contains no data', function () {
    // Range far in the future — no visitor points fall inside it.
    $report = GoAccessReport::forSite('default')->withinRange(
        CarbonImmutable::parse('2999-01-01'),
        CarbonImmutable::parse('2999-01-31'),
    );

    $g = $report->general();

    expect($report->visitors())->toBeEmpty()
        ->and($g->totalRequests)->toBe(0)
        ->and($g->uniqueVisitors)->toBe(0)
        ->and($g->notFound)->toBe(0);
});

it('derives the 404 count from the not_found panel when general omits it', function () {
    // GoAccess 1.11 does not include `not_found` in the general panel.
    $data = json_decode(file_get_contents($this->fixturePath('data.json')), true);
    unset($data['general']['not_found']);

    $path = tempnam(sys_get_temp_dir(), 'goaccess').'.json';
    file_put_contents($path, json_encode($data));
    config()->set('filament-goaccess.sites.default.json_path', $path);

    expect(GoAccessReport::forSite('default')->general()->notFound)->toBe(34);

    @unlink($path);
});

it('treats an open range as the full series', function () {
    $report = GoAccessReport::forSite('default')->withinRange(null, null);

    expect($report->visitors())->toHaveCount(7)
        ->and($report->general()->totalRequests)->toBe(1000);
});
