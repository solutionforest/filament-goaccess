<?php

namespace SolutionForest\FilamentGoAccess\Filament\Widgets\Concerns;

use Carbon\CarbonImmutable;
use SolutionForest\FilamentGoAccess\Support\GoAccessReport;
use SolutionForest\FilamentGoAccess\Support\Sites;

/**
 * Shared plumbing for GoAccess widgets: receives the active site + date window
 * as mount props (passed from the dashboard page) and builds a scoped report.
 */
trait InteractsWithGoAccess
{
    public ?string $site = null;

    /** ISO-8601 date strings, or null for an open bound. */
    public ?string $from = null;

    public ?string $to = null;

    protected ?GoAccessReport $reportInstance = null;

    protected function report(): GoAccessReport
    {
        if ($this->reportInstance !== null) {
            return $this->reportInstance;
        }

        $siteId = $this->site ?? Sites::defaultId() ?? 'default';

        return $this->reportInstance = GoAccessReport::forSite($siteId)
            ->withinRange($this->parseDate($this->from), $this->parseDate($this->to));
    }

    protected function parseDate(?string $value): ?CarbonImmutable
    {
        if (empty($value)) {
            return null;
        }

        try {
            return CarbonImmutable::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    protected function pollingInterval(): ?string
    {
        return config('filament-goaccess.polling_interval');
    }
}
