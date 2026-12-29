<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

/**
 * Emirates ID numbers: 15 digits, written 784-YYYY-NNNNNNN-C.
 *
 * 784 is the UAE's ISO 3166 country code, YYYY is usually the holder's
 * birth year, and C is a Luhn check digit over the first 14 digits.
 */
final class EmiratesId
{
    public static function isValid(mixed $value): bool
    {
        $digits = self::digits($value);

        return $digits !== null
            && str_starts_with($digits, '784')
            && self::luhn($digits);
    }

    /** Returns the ID as 784-YYYY-NNNNNNN-C, or null when it is not valid. */
    public static function format(mixed $value): ?string
    {
        if (! self::isValid($value)) {
            return null;
        }
        $d = self::digits($value);

        return substr($d, 0, 3).'-'.substr($d, 3, 4).'-'.substr($d, 7, 7).'-'.substr($d, 14, 1);
    }

    /** Returns the 15 digits with no separators, or null when it is not valid. */
    public static function normalize(mixed $value): ?string
    {
        return self::isValid($value) ? self::digits($value) : null;
    }

    /** The year block (digits 4 to 7), usually the holder's birth year. */
    public static function year(mixed $value): ?int
    {
        return self::isValid($value) ? (int) substr(self::digits($value), 3, 4) : null;
    }

    /** Masks the middle digits for display, e.g. 784-1990-*****67-1. */
    public static function mask(mixed $value): ?string
    {
        $formatted = self::format($value);

        return $formatted === null ? null : substr($formatted, 0, 9).'*****'.substr($formatted, 14);
    }

    private static function digits(mixed $value): ?string
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }
        $value = trim((string) $value);
        if (! preg_match('/^\d{3}[- ]?\d{4}[- ]?\d{7}[- ]?\d$/', $value)) {
            return null;
        }

        return preg_replace('/\D/', '', $value);
    }

    private static function luhn(string $digits): bool
    {
        $sum = 0;
        $double = false;
        for ($i = strlen($digits) - 1; $i >= 0; $i--) {
            $n = (int) $digits[$i];
            if ($double) {
                $n *= 2;
                if ($n > 9) {
                    $n -= 9;
                }
            }
            $sum += $n;
            $double = ! $double;
        }

        return $sum % 10 === 0;
    }
}
