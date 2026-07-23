<?php

namespace SolutionForest\FilamentGoAccess\Data;

use Carbon\CarbonImmutable;

/**
 * One point in the visitors-over-time series (the GoAccess "visitors" panel).
 *
 * GoAccess emits the date in the `data` field formatted per --date-spec. With
 * the default day spec it is "YYYYMMDD"; with `--date-spec=hr` it is
 * "YYYYMMDDHH". We parse whichever we can and keep the label for display.
 */
class VisitorPoint
{
    public function __construct(
        public readonly string $label,
        public readonly ?CarbonImmutable $date,
        public readonly int $hits,
        public readonly int $visitors,
        public readonly int $bytes,
    ) {}

    /**
     * @param  array<string, mixed>  $item
     */
    public static function fromArray(array $item): self
    {
        $rawDate = (string) ($item['data'] ?? '');

        return new self(
            label: $rawDate,
            date: self::parseDate($rawDate),
            hits: (int) data_get($item, 'hits.count', 0),
            visitors: (int) data_get($item, 'visitors.count', 0),
            bytes: (int) data_get($item, 'bytes.count', 0),
        );
    }

    private static function parseDate(string $value): ?CarbonImmutable
    {
        $value = trim($value);

        $format = match (strlen($value)) {
            8 => 'Ymd',        // 20240115
            10 => 'YmdH',      // 2024011513  (--date-spec=hr)
            default => null,
        };

        if ($format === null) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('!'.$format, $value) ?: null;
        } catch (\Throwable) {
            return null;
        }
    }
}
