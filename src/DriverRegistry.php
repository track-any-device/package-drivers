<?php

declare(strict_types=1);

namespace TrackAnyDevice\Drivers;

use TrackAnyDevice\Drivers\Contracts\DeviceDriverInterface;

/**
 * Maps a device type's `original_model` to its decoder class — replaces the old `Driver` DB model
 * + `driver_id`/`driver_class` (2b/2d). Each driver implements {@see DeviceDriverInterface} and
 * turns raw protocol events into a SignalObject | DeviceHeartBeat.
 *
 * GT06-family models (gt06n / vl103 / ob22 / g18 / ev02) are pending — their parsers depend on the
 * per-model protocol docs currently being gathered. AOT120 is GT06 but already has its own driver.
 */
final class DriverRegistry
{
    /** @var array<string, class-string<DeviceDriverInterface>> */
    private static array $map = [
        'p901' => P901Driver::class,
        'aot120' => AOT120Driver::class,
        'gf07' => GF07Driver::class,
        // pending protocol docs → Gt06Driver:
        // 'gt06n', 'vl103', 'ob22', 'g18', 'ev02'
    ];

    /** Resolve the driver class for an original model, or null if none is registered yet. */
    public static function classFor(?string $originalModel): ?string
    {
        if ($originalModel === null || $originalModel === '') {
            return null;
        }

        return self::$map[strtolower($originalModel)] ?? null;
    }

    /** Instantiate the driver for an original model (via the container), or null. */
    public static function resolve(?string $originalModel): ?DeviceDriverInterface
    {
        $class = self::classFor($originalModel);

        return $class ? app($class) : null;
    }

    /** Register or override a driver mapping (e.g. for GT06-family models once implemented). */
    public static function register(string $originalModel, string $driverClass): void
    {
        self::$map[strtolower($originalModel)] = $driverClass;
    }

    /** @return array<string, class-string<DeviceDriverInterface>> */
    public static function all(): array
    {
        return self::$map;
    }
}
