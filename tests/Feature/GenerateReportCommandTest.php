<?php

use SolutionForest\FilamentGoAccess\Support\GoAccessReport;

it('does nothing in external mode', function () {
    config()->set('filament-goaccess.mode', 'external');

    $this->artisan('goaccess:generate')
        ->expectsOutputToContain('external')
        ->assertExitCode(0);
});

it('fails cleanly when a site has no readable logs', function () {
    config()->set('filament-goaccess.mode', 'managed');
    config()->set('filament-goaccess.sites', [
        'default' => [
            'label' => 'Default',
            'log_paths' => ['/var/log/definitely-missing-'.uniqid().'.log'],
            'json_path' => sys_get_temp_dir().'/goaccess-out.json',
        ],
    ]);

    $this->artisan('goaccess:generate default')
        ->assertExitCode(1);
});

it('errors on an unknown site id', function () {
    config()->set('filament-goaccess.mode', 'managed');

    $this->artisan('goaccess:generate ghost')
        ->assertExitCode(1);
});

it('generates a parseable report with the real goaccess binary', function () {
    $binary = trim((string) shell_exec('command -v goaccess'));

    if ($binary === '') {
        $this->markTestSkipped('goaccess binary not installed.');
    }

    $out = sys_get_temp_dir().'/goaccess-test-'.uniqid().'.json';

    config()->set('filament-goaccess.mode', 'managed');
    config()->set('filament-goaccess.persist', false);
    config()->set('filament-goaccess.binary', $binary);
    config()->set('filament-goaccess.log_format', 'COMBINED');
    config()->set('filament-goaccess.extra_args', ['--no-global-config']);
    config()->set('filament-goaccess.sites', [
        'default' => [
            'label' => 'Default',
            'log_paths' => [$this->fixturePath('access.log')],
            'json_path' => $out,
        ],
    ]);

    $this->artisan('goaccess:generate default')->assertExitCode(0);

    expect(is_file($out))->toBeTrue();

    $report = GoAccessReport::forSite('default');

    expect($report->isAvailable())->toBeTrue()
        ->and($report->general()->totalRequests)->toBeGreaterThan(0);

    @unlink($out);
});
