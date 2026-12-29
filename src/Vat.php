<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

use InvalidArgumentException;

/**
 * UAE VAT calculations. The standard rate is 5%.
 *
 * All maths is done in whole fils (1/100 AED) so results never pick up
 * floating-point drift, and rounding is half up to the nearest fils.
 */
final class Vat
{
    public const STANDARD_RATE = 5.0;

    /** The VAT due on a net (VAT-exclusive) amount. */
    public static function on(float|int|string $net, float $ratePercent = self::STANDARD_RATE): float
    {
        return self::toAed(self::vatFils(self::toFils($net), $ratePercent));
    }

    /** Net amount plus VAT. */
    public static function add(float|int|string $net, float $ratePercent = self::STANDARD_RATE): float
    {
        $fils = self::toFils($net);

        return self::toAed($fils + self::vatFils($fils, $ratePercent));
    }

    /** The VAT contained in a gross (VAT-inclusive) amount. */
    public static function extract(float|int|string $gross, float $ratePercent = self::STANDARD_RATE): float
    {
        $fils = self::toFils($gross);

        return self::toAed($fils - self::netFils($fils, $ratePercent));
    }

    /** The net amount behind a gross (VAT-inclusive) amount. */
    public static function remove(float|int|string $gross, float $ratePercent = self::STANDARD_RATE): float
    {
        return self::toAed(self::netFils(self::toFils($gross), $ratePercent));
    }

    /**
     * Net, VAT and gross together for a net amount, e.g. for an invoice line.
     *
     * @return array{net: float, vat: float, gross: float, rate: float}
     */
    public static function breakdown(float|int|string $net, float $ratePercent = self::STANDARD_RATE): array
    {
        $netFils = self::toFils($net);
        $vatFils = self::vatFils($netFils, $ratePercent);

        return [
            'net' => self::toAed($netFils),
            'vat' => self::toAed($vatFils),
            'gross' => self::toAed($netFils + $vatFils),
            'rate' => $ratePercent,
        ];
    }

    private static function vatFils(int $netFils, float $ratePercent): int
    {
        self::checkRate($ratePercent);

        return self::roundHalfUp($netFils * $ratePercent / 100);
    }

    private static function netFils(int $grossFils, float $ratePercent): int
    {
        self::checkRate($ratePercent);

        return self::roundHalfUp($grossFils * 100 / (100 + $ratePercent));
    }

    private static function toFils(float|int|string $amount): int
    {
        if (is_string($amount)) {
            $amount = str_replace([',', ' '], '', trim($amount));
            if (! is_numeric($amount)) {
                throw new InvalidArgumentException("Not an amount: {$amount}");
            }
        }

        return self::roundHalfUp((float) $amount * 100);
    }

    private static function toAed(int $fils): float
    {
        return $fils / 100;
    }

    private static function roundHalfUp(float $value): int
    {
        // Nudge by a tiny epsilon so 0.125 * 100 = 12.4999... still rounds up.
        return (int) round($value + ($value >= 0 ? 1e-9 : -1e-9), 0, PHP_ROUND_HALF_UP);
    }

    private static function checkRate(float $ratePercent): void
    {
        if ($ratePercent < 0 || $ratePercent > 100) {
            throw new InvalidArgumentException("VAT rate must be between 0 and 100, got {$ratePercent}");
        }
    }
}
