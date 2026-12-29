<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

use NumberFormatter;

/**
 * Formatting amounts in UAE dirhams (AED).
 */
final class Aed
{
    /** English format, e.g. "AED 1,234.50". */
    public static function format(float|int $amount, int $decimals = 2, bool $withCode = true): string
    {
        $sign = $amount < 0 ? '-' : '';
        $number = number_format(abs($amount), $decimals, '.', ',');

        return $withCode ? "{$sign}AED {$number}" : "{$sign}{$number}";
    }

    /**
     * Arabic (ar_AE) format using the intl extension, e.g. "1,234.50 د.إ.‏".
     * The exact output depends on the ICU version installed on the server.
     * Falls back to "1,234.50 د.إ" when intl is not installed.
     */
    public static function formatArabic(float|int $amount, int $decimals = 2): string
    {
        if (class_exists(NumberFormatter::class)) {
            $f = new NumberFormatter('ar_AE', NumberFormatter::CURRENCY);
            $f->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);
            $out = $f->formatCurrency((float) $amount, 'AED');
            if ($out !== false) {
                return $out;
            }
        }

        return number_format((float) $amount, $decimals, '.', ',').' د.إ';
    }

    /** Parses "AED 1,234.50", "1,234.50 AED" or "1234.5" into a float. */
    public static function parse(string $value): ?float
    {
        $clean = preg_replace('/(AED|Dhs?\.?|د\.إ\.?|\s|,)/iu', '', $value);

        return is_numeric($clean) ? (float) $clean : null;
    }
}
