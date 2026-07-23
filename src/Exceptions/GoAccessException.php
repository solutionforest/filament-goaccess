<?php

namespace SolutionForest\FilamentGoAccess\Exceptions;

use RuntimeException;

class GoAccessException extends RuntimeException
{
    public static function unknownSite(string $siteId): self
    {
        return new self("Unknown GoAccess site [{$siteId}]. Check config/filament-goaccess.php.");
    }

    /**
     * @param  array<int, string>  $paths
     */
    public static function noReadableLogs(string $siteId, array $paths): self
    {
        return new self(sprintf(
            'No readable log files for site [%s]. Looked for: %s',
            $siteId,
            implode(', ', $paths),
        ));
    }

    public static function commandFailed(string $command, string $stderr): self
    {
        $hint = str_contains($stderr, 'not found') || str_contains($stderr, 'command not found')
            ? ' Is the `goaccess` binary installed and on PATH?'
            : '';

        return new self("GoAccess command failed.{$hint}\n\nCommand: {$command}\n\n{$stderr}");
    }
}
