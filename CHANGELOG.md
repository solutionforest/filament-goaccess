# Changelog

All notable changes to `filament-goaccess` are documented here. The format is
based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this
project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-07-23

First public release. A native GoAccess analytics dashboard for the Filament
admin panel — no iframe, no application database.

### Added

- **GoAccess dashboard page** for Filament **v4 and v5**, registered via
  `GoAccessPlugin::make()`.
- **Native widgets** rendered from GoAccess JSON:
  - Summary stat tiles (unique visitors, requests, bandwidth, 404s, failed).
  - Traffic-over-time line chart and status-code doughnut, two per row.
  - Native Filament tables for Top Requests, Not Found (404), Top Hosts,
    Referring Sites, Browsers, and Operating Systems.
- **Two data modes**, configurable per install:
  - `managed` — the plugin runs the `goaccess` binary via
    `php artisan goaccess:generate` (schedulable), with optional cumulative
    on-disk persistence (`--persist`/`--restore`).
  - `external` — reads a `data.json` produced by any pipeline.
- **Multi-site support** with an automatic site switcher in the toolbar.
- **Date-range filter** (Today / 7 days / 30 days / All / custom) that reslices
  the summary and time series live.
- **Live updates** via Livewire polling at a configurable interval.
- Graceful empty state — missing, stale, or corrupt JSON never 500s.
- Pest + Orchestra Testbench suite, including a real-`goaccess` integration
  test, plus a Docker environment for running it without host installs.

### Notes

- Requires the `goaccess` binary only in `managed` mode.
- No Laravel database tables are created; GoAccess JSON is the source of truth.

[1.0.0]: https://github.com/solutionforest/filament-goaccess/releases/tag/v1.0.0
