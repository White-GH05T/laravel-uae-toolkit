<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

/**
 * UAE IBANs: 23 characters, AE + 2 check digits + 3-digit bank code
 * + 16-digit account number, validated with the ISO 13616 mod-97 check.
 */
final class UaeIban
{
    public static function isValid(mixed $value): bool
    {
        $iban = self::clean($value);
        if ($iban === null || ! preg_match('/^AE\d{21}$/', $iban)) {
            return false;
        }
        $rearranged = substr($iban, 4).substr($iban, 0, 4);
        $numeric = '';
        foreach (str_split($rearranged) as $ch) {
            $numeric .= ctype_alpha($ch) ? (string) (ord($ch) - 55) : $ch;
        }
        $remainder = 0;
        foreach (str_split($numeric, 7) as $chunk) {
            $remainder = (int) ($remainder.$chunk) % 97;
        }

        return $remainder === 1;
    }

    /** The IBAN in upper case with no spaces, or null. */
    public static function normalize(mixed $value): ?string
    {
        return self::isValid($value) ? self::clean($value) : null;
    }

    /** Printed form in groups of four, e.g. AE07 0331 2345 6789 0123 456. */
    public static function format(mixed $value): ?string
    {
        $iban = self::normalize($value);

        return $iban === null ? null : trim(chunk_split($iban, 4, ' '));
    }

    /** The 3-digit bank identifier (positions 5 to 7). */
    public static function bankCode(mixed $value): ?string
    {
        $iban = self::normalize($value);

        return $iban === null ? null : substr($iban, 4, 3);
    }

    /** The 16-digit account number. */
    public static function accountNumber(mixed $value): ?string
    {
        $iban = self::normalize($value);

        return $iban === null ? null : substr($iban, 7);
    }

    private static function clean(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        return strtoupper(preg_replace('/\s+/', '', $value));
    }
}
