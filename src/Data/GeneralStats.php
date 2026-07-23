<?php

namespace SolutionForest\FilamentGoAccess\Data;

/**
 * The GoAccess "general" panel — the summary numbers shown at the top.
 */
class GeneralStats
{
    public function __construct(
        public readonly int $totalRequests,
        public readonly int $validRequests,
        public readonly int $failedRequests,
        public readonly int $uniqueVisitors,
        public readonly int $referrers,
        public readonly int $notFound,
        public readonly int $uniqueFiles,
        public readonly int $staticFiles,
        public readonly int $logSize,
        public readonly int $bandwidth,
        public readonly ?string $dateTime,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $general
     */
    public static function fromArray(array $general): self
    {
        return new self(
            totalRequests: (int) ($general['total_requests'] ?? 0),
            validRequests: (int) ($general['valid_requests'] ?? 0),
            failedRequests: (int) ($general['failed_requests'] ?? 0),
            uniqueVisitors: (int) ($general['unique_visitors'] ?? 0),
            referrers: (int) ($general['referrers'] ?? 0),
            notFound: (int) ($general['not_found'] ?? 0),
            uniqueFiles: (int) ($general['unique_files'] ?? 0),
            staticFiles: (int) ($general['static_files'] ?? 0),
            logSize: (int) ($general['log_size'] ?? 0),
            bandwidth: (int) ($general['bandwidth'] ?? 0),
            dateTime: $general['date_time'] ?? null,
            raw: $general,
        );
    }

    public static function empty(): self
    {
        return new self(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, null);
    }

    /**
     * Return a copy with the given fields overridden.
     *
     * @param  array<string, int|string|null>  $overrides
     */
    public function with(array $overrides): self
    {
        return new self(
            totalRequests: $overrides['totalRequests'] ?? $this->totalRequests,
            validRequests: $overrides['validRequests'] ?? $this->validRequests,
            failedRequests: $overrides['failedRequests'] ?? $this->failedRequests,
            uniqueVisitors: $overrides['uniqueVisitors'] ?? $this->uniqueVisitors,
            referrers: $overrides['referrers'] ?? $this->referrers,
            notFound: $overrides['notFound'] ?? $this->notFound,
            uniqueFiles: $overrides['uniqueFiles'] ?? $this->uniqueFiles,
            staticFiles: $overrides['staticFiles'] ?? $this->staticFiles,
            logSize: $overrides['logSize'] ?? $this->logSize,
            bandwidth: $overrides['bandwidth'] ?? $this->bandwidth,
            dateTime: $overrides['dateTime'] ?? $this->dateTime,
            raw: $this->raw,
        );
    }
}
