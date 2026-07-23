<?php

namespace SolutionForest\FilamentGoAccess\Commands;

use Illuminate\Console\Command;
use SolutionForest\FilamentGoAccess\Exceptions\GoAccessException;
use SolutionForest\FilamentGoAccess\Support\GoAccessRunner;
use SolutionForest\FilamentGoAccess\Support\Sites;

class GenerateReportCommand extends Command
{
    protected $signature = 'goaccess:generate
        {site? : Site id from config; omit to generate all sites}
        {--from= : Start date (Y-m-d) for a scoped report}
        {--to= : End date (Y-m-d) for a scoped report}';

    protected $description = 'Generate GoAccess JSON report(s) for the dashboard (managed mode).';

    public function handle(GoAccessRunner $runner): int
    {
        if (config('filament-goaccess.mode') !== 'managed') {
            $this->warn('filament-goaccess is in "external" mode; nothing to generate.');

            return self::SUCCESS;
        }

        $siteArg = $this->argument('site');
        $siteIds = $siteArg ? [$siteArg] : array_keys(Sites::all());

        if ($siteIds === []) {
            $this->error('No sites configured in config/filament-goaccess.php.');

            return self::FAILURE;
        }

        $options = [
            'from' => $this->option('from'),
            'to' => $this->option('to'),
        ];

        $failed = false;

        foreach ($siteIds as $siteId) {
            if (! Sites::exists($siteId)) {
                $this->error("Unknown site [{$siteId}].");
                $failed = true;

                continue;
            }

            try {
                $path = $runner->generate($siteId, $options);
                $this->info("[{$siteId}] report written to {$path}");
            } catch (GoAccessException $e) {
                $this->error("[{$siteId}] {$e->getMessage()}");
                $failed = true;
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
