<?php

use SolutionForest\FilamentGoAccess\Support\Sites;

it('normalizes sites with global defaults merged in', function () {
    config()->set('filament-goaccess.log_format', 'VCOMBINED');
    config()->set('filament-goaccess.extra_args', ['--ignore-crawlers']);
    config()->set('filament-goaccess.sites', [
        'blog' => [
            'label' => 'Blog',
            'log_paths' => ['/var/log/blog.log'],
            'json_path' => '/tmp/blog.json',
            'extra_args' => ['--geoip-database=/geo.mmdb'],
        ],
    ]);

    $site = Sites::get('blog');

    expect($site['id'])->toBe('blog')
        ->and($site['label'])->toBe('Blog')
        ->and($site['log_format'])->toBe('VCOMBINED')
        ->and($site['extra_args'])->toBe(['--ignore-crawlers', '--geoip-database=/geo.mmdb']);
});

it('falls back to the first site as default', function () {
    config()->set('filament-goaccess.sites', [
        'primary' => ['label' => 'Primary', 'json_path' => '/tmp/p.json'],
        'secondary' => ['label' => 'Secondary', 'json_path' => '/tmp/s.json'],
    ]);

    expect(Sites::defaultId())->toBe('primary')
        ->and(Sites::get()['label'])->toBe('Primary')
        ->and(Sites::exists('secondary'))->toBeTrue()
        ->and(Sites::exists('nope'))->toBeFalse();
});

it('builds select options as id => label', function () {
    config()->set('filament-goaccess.sites', [
        'a' => ['label' => 'Site A', 'json_path' => '/tmp/a.json'],
        'b' => ['label' => 'Site B', 'json_path' => '/tmp/b.json'],
    ]);

    expect(Sites::options()->all())->toBe(['a' => 'Site A', 'b' => 'Site B']);
});
