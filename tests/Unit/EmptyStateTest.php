<?php

use SolutionForest\FilamentGoAccess\Support\GoAccessReport;

it('reports unavailable when the JSON is missing', function () {
    config()->set('filament-goaccess.sites.default.json_path', '/tmp/does-not-exist-'.uniqid().'.json');

    $report = GoAccessReport::forSite('default');

    expect($report->isAvailable())->toBeFalse()
        ->and($report->error())->toContain('not found')
        ->and($report->general()->totalRequests)->toBe(0)
        ->and($report->visitors())->toBeEmpty()
        ->and($report->statusCodes())->toBe([]);
});

it('reports unavailable when the JSON is corrupt', function () {
    $path = tempnam(sys_get_temp_dir(), 'goaccess').'.json';
    file_put_contents($path, '{ not valid json ');
    config()->set('filament-goaccess.sites.default.json_path', $path);

    $report = GoAccessReport::forSite('default');

    expect($report->isAvailable())->toBeFalse()
        ->and($report->error())->toContain('valid JSON');

    @unlink($path);
});

it('never throws for an empty file', function () {
    $path = tempnam(sys_get_temp_dir(), 'goaccess').'.json';
    file_put_contents($path, '');
    config()->set('filament-goaccess.sites.default.json_path', $path);

    $report = GoAccessReport::forSite('default');

    expect($report->isAvailable())->toBeFalse();

    @unlink($path);
});
