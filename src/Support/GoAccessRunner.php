<?php

namespace SolutionForest\FilamentGoAccess\Support;

use Illuminate\Support\Facades\Process;
use SolutionForest\FilamentGoAccess\Exceptions\GoAccessException;

/**
 * Managed mode: invokes the `goaccess` binary to (re)generate a site's JSON.
 *
 * Not used in "external" mode — there the JSON is produced by another pipeline.
 */
class GoAccessRunner
{
    /**
     * Generate the JSON report for a site. Returns the absolute JSON path.
     *
     * @param  array{from?: ?string, to?: ?string}  $options
     */
    public function generate(string $siteId, array $options = []): string
    {
        $site = Sites::get($siteId);

        if ($site === []) {
            throw GoAccessException::unknownSite($siteId);
        }

        $logPaths = array_filter($site['log_paths'], fn ($p) => is_file($p));

        if ($logPaths === []) {
            throw GoAccessException::noReadableLogs($siteId, $site['log_paths']);
        }

        $jsonPath = $site['json_path'];
        $this->ensureDirectory(dirname($jsonPath));

        $command = $this->buildCommand($site, $logPaths, $jsonPath, $options);

        $result = Process::timeout(config('filament-goaccess.timeout', 300))
            ->run($command);

        if (! $result->successful()) {
            throw GoAccessException::commandFailed(
                implode(' ', $command),
                trim($result->errorOutput() ?: $result->output()),
            );
        }

        return $jsonPath;
    }

    /**
     * @param  array<string, mixed>  $site
     * @param  array<int, string>  $logPaths
     * @param  array{from?: ?string, to?: ?string}  $options
     * @return array<int, string>
     */
    protected function buildCommand(array $site, array $logPaths, string $jsonPath, array $options): array
    {
        $binary = config('filament-goaccess.binary', 'goaccess');

        $command = [$binary, ...$logPaths];

        $command[] = '--log-format='.$site['log_format'];
        $command[] = '-o';
        $command[] = $jsonPath;
        $command[] = '--json-pretty-print';

        // Cumulative on-disk DB so totals survive log rotation (no Laravel DB).
        if (config('filament-goaccess.persist', true)) {
            $dbPath = $site['db_path'];
            $this->ensureDirectory($dbPath);
            $command[] = '--persist';
            $command[] = '--restore';
            $command[] = '--db-path='.$dbPath;
        }

        // Optional server-side date window (managed mode accurate filtering).
        if (! empty($options['from'])) {
            $command[] = '--date-spec=date';
            $command[] = '--date-format=%Y-%m-%d';
        }

        foreach ($site['extra_args'] as $arg) {
            $command[] = $arg;
        }

        return $command;
    }

    protected function ensureDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }
}
