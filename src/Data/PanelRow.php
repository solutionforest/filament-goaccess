<?php

namespace SolutionForest\FilamentGoAccess\Data;

/**
 * A single row within a GoAccess panel (Requests, Not Found, Hosts, ...).
 *
 * GoAccess encodes each metric as { "count": n, "percent": p }. We flatten the
 * common ones into scalar properties while keeping the raw item for edge fields.
 */
class PanelRow
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly string $data,
        public readonly int $hits,
        public readonly float $hitsPercent,
        public readonly int $visitors,
        public readonly float $visitorsPercent,
        public readonly int $bytes,
        public readonly ?string $method = null,
        public readonly ?string $protocol = null,
        public readonly array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $item
     */
    public static function fromArray(array $item): self
    {
        return new self(
            data: (string) ($item['data'] ?? ''),
            hits: (int) data_get($item, 'hits.count', 0),
            hitsPercent: (float) data_get($item, 'hits.percent', 0),
            visitors: (int) data_get($item, 'visitors.count', 0),
            visitorsPercent: (float) data_get($item, 'visitors.percent', 0),
            bytes: (int) data_get($item, 'bytes.count', 0),
            method: $item['method'] ?? null,
            protocol: $item['protocol'] ?? null,
            raw: $item,
        );
    }
}
