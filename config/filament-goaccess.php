<?php

// config for SolutionForest/FilamentGoAccess

return [

    /*
    |--------------------------------------------------------------------------
    | Data source mode
    |--------------------------------------------------------------------------
    |
    | "managed"  - this package runs the `goaccess` binary for you (via the
    |              `goaccess:generate` command / scheduler) to produce the JSON.
    | "external" - some other pipeline writes the JSON; this package only reads
    |              the file at each site's `json_path`.
    |
    */
    'mode' => env('GOACCESS_MODE', 'managed'),

    /*
    |--------------------------------------------------------------------------
    | GoAccess binary
    |--------------------------------------------------------------------------
    |
    | Path to (or name of) the goaccess executable. Only used in "managed" mode.
    |
    */
    'binary' => env('GOACCESS_BINARY', 'goaccess'),

    /*
    |--------------------------------------------------------------------------
    | Default log format
    |--------------------------------------------------------------------------
    |
    | Any GoAccess predefined format name (COMBINED, VCOMBINED, COMMON, VCOMMON,
    | W3C, CLOUDFRONT, CLOUDSTORAGE, AWSELB, AWSS3, CADDY, ...) or a custom
    | log-format string. Can be overridden per-site.
    |
    */
    'log_format' => env('GOACCESS_LOG_FORMAT', 'COMBINED'),

    /*
    |--------------------------------------------------------------------------
    | Live polling interval
    |--------------------------------------------------------------------------
    |
    | How often the dashboard widgets re-read the JSON (Livewire poll). Set to
    | null to disable polling. Accepts Filament interval strings ("10s", "30s").
    |
    */
    'polling_interval' => env('GOACCESS_POLL', '10s'),

    /*
    |--------------------------------------------------------------------------
    | Default date range
    |--------------------------------------------------------------------------
    |
    | Initial window for the dashboard filter: "today" | "7d" | "30d" | "all".
    |
    */
    'default_range' => env('GOACCESS_RANGE', '7d'),

    /*
    |--------------------------------------------------------------------------
    | Extra `goaccess` arguments applied to every site (managed mode)
    |--------------------------------------------------------------------------
    */
    'extra_args' => [
        '--no-global-config',
        '--ignore-crawlers',
    ],

    /*
    |--------------------------------------------------------------------------
    | Persist GoAccess incremental on-disk database
    |--------------------------------------------------------------------------
    |
    | When true (managed mode), runs are cumulative via GoAccess's own on-disk
    | DB (--persist / --restore --db-path=<site db_path>), so totals survive log
    | rotation without re-parsing whole logs. No Laravel database is used.
    |
    */
    'persist' => env('GOACCESS_PERSIST', true),

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'group' => 'Analytics',
        'sort' => 50,
        'icon' => 'heroicon-o-chart-bar',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sites
    |--------------------------------------------------------------------------
    |
    | One entry per log source. Keys are the internal site id used by the site
    | switcher and the `goaccess:generate {site}` argument.
    |
    |  label      - shown in the site switcher
    |  log_paths  - one or more access-log files (managed mode)
    |  json_path  - where JSON is written (managed) / read from (external)
    |  db_path    - GoAccess incremental DB dir (managed + persist)
    |  log_format - override the global log_format for this site (optional)
    |  extra_args - extra goaccess args for this site (optional, merged)
    |
    */
    'sites' => [
        'default' => [
            'label' => 'Default site',
            'log_paths' => [
                storage_path('logs/access.log'),
            ],
            'json_path' => storage_path('app/goaccess/default.json'),
            'db_path' => storage_path('app/goaccess/default-db'),
            'log_format' => null,
            'extra_args' => [],
        ],
    ],
];
