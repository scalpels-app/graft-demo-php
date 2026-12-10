<?php

namespace App\Support;

/**
 * Describes how this request is being served. The counter is a static, the
 * kind of state that resets on every classic request and survives between
 * requests in an Octane worker.
 */
class Runtime
{
    private static int $requests = 0;

    private static ?float $bootedAt = null;

    public static function describe(): array
    {
        self::$bootedAt ??= microtime(true);
        self::$requests++;

        // Octane binds its client only in the apps its workers boot...
        $octane = app()->bound(\Laravel\Octane\Contracts\Client::class);

        return [
            'mode' => $octane ? 'octane' : 'classic',
            'requests_in_process' => self::$requests,
            'process_age_seconds' => round(microtime(true) - self::$bootedAt, 1),
            'pid' => getmypid(),
        ];
    }
}
