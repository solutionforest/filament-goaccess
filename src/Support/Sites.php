<?php

namespace SolutionForest\FilamentGoAccess\Support;

use Illuminate\Support\Collection;

/**
 * Resolves site configuration from `config/filament-goaccess.php`, applying
 * per-site defaults (log format, extra args) from the global config.
 */
class Sites
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        $sites = config('filament-goaccess.sites', []);

        return collect($sites)
            ->map(fn (array $site, string $id) => static::normalize($id, $site))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function get(?string $id = null): array
    {
        $sites = static::all();

        if ($id !== null && isset($sites[$id])) {
            return $sites[$id];
        }

        return $sites[static::defaultId()] ?? [];
    }

    public static function defaultId(): ?string
    {
        return array_key_first(config('filament-goaccess.sites', [])) ?: null;
    }

    public static function exists(string $id): bool
    {
        return array_key_exists($id, config('filament-goaccess.sites', []));
    }

    /**
     * Options for a Filament select: [id => label].
     *
     * @return Collection<string, string>
     */
    public static function options(): Collection
    {
        return collect(static::all())->map(fn (array $site) => $site['label']);
    }

    /**
     * @param  array<string, mixed>  $site
     * @return array<string, mixed>
     */
    protected static function normalize(string $id, array $site): array
    {
        return [
            'id' => $id,
            'label' => $site['label'] ?? ucfirst($id),
            'log_paths' => array_values((array) ($site['log_paths'] ?? [])),
            'json_path' => $site['json_path'] ?? storage_path("app/goaccess/{$id}.json"),
            'db_path' => $site['db_path'] ?? storage_path("app/goaccess/{$id}-db"),
            'log_format' => $site['log_format'] ?? config('filament-goaccess.log_format', 'COMBINED'),
            'extra_args' => array_values(array_merge(
                (array) config('filament-goaccess.extra_args', []),
                (array) ($site['extra_args'] ?? []),
            )),
        ];
    }
}
