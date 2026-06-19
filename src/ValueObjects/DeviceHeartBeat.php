<?php

declare(strict_types=1);

namespace TrackAnyDevice\Drivers\ValueObjects;

use Carbon\CarbonImmutable;

/**
 * Lightweight "device is alive" ping produced by a device driver — distinct from a full
 * {@see SignalObject} telemetry record.
 *
 * A driver returns a DeviceHeartBeat when the device emits a keep-alive / login / status frame
 * with no positional fix: the platform updates the device's last-seen (and optional battery/signal)
 * without recording a full signal. Pairs with the per-`originalModel` driver decode introduced in
 * the 2026-06 restructure (driver `decode(raw) → SignalObject | DeviceHeartBeat`).
 */
readonly class DeviceHeartBeat
{
    public function __construct(
        public ?int $batteryPercent = null,
        public ?int $gsmSignal = null,
        public ?int $statusFlags = null,
        public ?string $rawPayload = null,
        public array $extra = [],
        public ?CarbonImmutable $deviceTime = null,
        public ?CarbonImmutable $serverTime = null,
    ) {}
}
