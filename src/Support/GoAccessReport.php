<?php

namespace SolutionForest\FilamentGoAccess\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use SolutionForest\FilamentGoAccess\Data\GeneralStats;
use SolutionForest\FilamentGoAccess\Data\PanelRow;
use SolutionForest\FilamentGoAccess\Data\VisitorPoint;

/**
 * Loads and parses a GoAccess `data.json` snapshot for a single site.
 *
 * The class never throws for missing / unreadable / corrupt JSON — callers get
 * an "unavailable" report with empty accessors so widgets can render a friendly
 * empty state instead of a 500.
 */
class GoAccessReport
{
    /** @var array<string, mixed>|null */
    protected ?array $data = null;

    protected bool $available = false;

    protected ?string $error = null;

    protected ?CarbonImmutable $generatedAt = null;

    /**
     * Range filter applied to time-series accessors (null = no bound).
     */
    protected ?CarbonImmutable $from = null;

    protected ?CarbonImmutable $to = null;

    public function __construct(
        public readonly string $siteId,
        protected readonly string $jsonPath,
    ) {
        $this->load();
    }

    public static function forSite(string $siteId): self
    {
        $site = Sites::get($siteId);

        return new self($siteId, $site['json_path'] ?? '');
    }

    /**
     * Return a copy scoped to the given date window. `null` bounds are open.
     */
    public function withinRange(?CarbonImmutable $from, ?CarbonImmutable $to): self
    {
        $clone = clone $this;
        $clone->from = $from;
        $clone->to = $to;

        return $clone;
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    public function error(): ?string
    {
        return $this->error;
    }

    public function generatedAt(): ?CarbonImmutable
    {
        return $this->generatedAt;
    }

    /**
     * The GoAccess "general" summary, recomputed against the active range when
     * the visitors panel supports it (otherwise the raw snapshot totals).
     */
    public function general(): GeneralStats
    {
        if (! $this->available) {
            return GeneralStats::empty();
        }

        $general = GeneralStats::fromArray($this->data['general'] ?? []);

        // GoAccess 1.11 omits `not_found` from the general panel; derive it
        // from the not_found panel so the 404 tile is always populated.
        $notFound = $general->notFound ?: (int) $this->panel('not_found')->sum(fn (PanelRow $r) => $r->hits);
        $general = $general->with(['notFound' => $notFound]);

        if (! $this->hasRange()) {
            return $general;
        }

        // Re-derive request / visitor / bandwidth totals from the in-window
        // time series so the tiles agree with the chart.
        $points = $this->visitors();

        if ($points->isEmpty()) {
            return $general->with([
                'totalRequests' => 0,
                'uniqueVisitors' => 0,
                'bandwidth' => 0,
                'notFound' => 0,
            ]);
        }

        return $general->with([
            'totalRequests' => (int) $points->sum(fn (VisitorPoint $p) => $p->hits),
            'uniqueVisitors' => (int) $points->sum(fn (VisitorPoint $p) => $p->visitors),
            'bandwidth' => (int) $points->sum(fn (VisitorPoint $p) => $p->bytes),
        ]);
    }

    /**
     * The visitors-over-time series, filtered + sorted ascending by date.
     *
     * @return Collection<int, VisitorPoint>
     */
    public function visitors(): Collection
    {
        return $this->panelItems('visitors')
            ->map(fn (array $item) => VisitorPoint::fromArray($item))
            ->filter(fn (VisitorPoint $p) => $this->inRange($p->date))
            ->sortBy(fn (VisitorPoint $p) => $p->date?->timestamp ?? 0)
            ->values();
    }

    /**
     * Rows for a table-style panel (requests, not_found, hosts, browsers, ...).
     *
     * @return Collection<int, PanelRow>
     */
    public function panel(string $name): Collection
    {
        return $this->panelItems($name)
            ->map(fn (array $item) => PanelRow::fromArray($item))
            ->values();
    }

    /**
     * Status-code buckets: e.g. ["2xx" => 1200, "4xx" => 34, ...].
     *
     * @return array<string, int>
     */
    public function statusCodes(): array
    {
        $buckets = [];

        foreach ($this->panelItems('status_codes') as $item) {
            $code = (string) ($item['data'] ?? '');
            $group = ctype_digit($code[0] ?? '') ? $code[0].'xx' : $code;
            $buckets[$group] = ($buckets[$group] ?? 0) + (int) data_get($item, 'hits.count', 0);
        }

        ksort($buckets);

        return $buckets;
    }

    protected function hasRange(): bool
    {
        return $this->from !== null || $this->to !== null;
    }

    protected function inRange(?CarbonImmutable $date): bool
    {
        if (! $this->hasRange()) {
            return true;
        }

        // Rows without a parseable date are kept only for the open range.
        if ($date === null) {
            return false;
        }

        if ($this->from !== null && $date->lt($this->from->startOfDay())) {
            return false;
        }

        if ($this->to !== null && $date->gt($this->to->endOfDay())) {
            return false;
        }

        return true;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function panelItems(string $name): Collection
    {
        $items = data_get($this->data, "{$name}.data", []);

        return collect(is_array($items) ? $items : []);
    }

    protected function load(): void
    {
        if ($this->jsonPath === '' || ! is_file($this->jsonPath)) {
            $this->error = 'GoAccess report not found. Run `php artisan goaccess:generate`.';

            return;
        }

        $mtime = @filemtime($this->jsonPath) ?: 0;
        $cacheKey = 'filament-goaccess.report.'.md5($this->jsonPath).'.'.$mtime;

        $decoded = cache()->remember($cacheKey, now()->addMinutes(10), function () {
            $contents = @file_get_contents($this->jsonPath);

            if ($contents === false || $contents === '') {
                return ['__error' => 'GoAccess report is empty or unreadable.'];
            }

            try {
                return json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                return ['__error' => 'GoAccess report is not valid JSON: '.$e->getMessage()];
            }
        });

        if (isset($decoded['__error'])) {
            $this->error = $decoded['__error'];

            return;
        }

        $this->data = $decoded;
        $this->available = true;
        $this->generatedAt = CarbonImmutable::createFromTimestamp($mtime);
    }
}
