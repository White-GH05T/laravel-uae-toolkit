<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

/**
 * UAE phone numbers (+971).
 *
 * Accepts the common ways people type them: 0501234567, 050 123 4567,
 * 501234567, 971501234567, +971 50 123 4567, 00971-50-123-4567.
 */
final class UaePhone
{
    public const MOBILE = 'mobile';
    public const LANDLINE = 'landline';
    public const TOLL_FREE = 'toll_free';
    public const SHARED_COST = 'shared_cost';

    /** Mobile prefixes and the operator each range was first assigned to. */
    public const MOBILE_PREFIXES = [
        '50' => 'Etisalat (e&)',
        '52' => 'du',
        '53' => 'Virgin Mobile',
        '54' => 'Etisalat (e&)',
        '55' => 'du',
        '56' => 'Etisalat (e&)',
        '57' => 'DOMC',
        '58' => 'du',
    ];

    /** Landline area codes. */
    public const AREA_CODES = [
        '2' => 'Abu Dhabi',
        '3' => 'Al Ain',
        '4' => 'Dubai',
        '6' => 'Sharjah, Ajman, Umm Al Quwain',
        '7' => 'Ras Al Khaimah',
        '8' => 'Al Dhafra',
        '9' => 'Fujairah',
    ];

    public static function isValid(mixed $value): bool
    {
        return self::type($value) !== null;
    }

    public static function isMobile(mixed $value): bool
    {
        return self::type($value) === self::MOBILE;
    }

    /** One of the type constants, or null when it is not a UAE number. */
    public static function type(mixed $value): ?string
    {
        $n = self::national($value);
        if ($n === null) {
            return null;
        }

        return match (true) {
            (bool) preg_match('/^5[02345678]\d{7}$/', $n) => self::MOBILE,
            // 800 and 600 are checked before landlines, which can also start with 8 or 6.
            (bool) preg_match('/^800\d{3,7}$/', $n) => self::TOLL_FREE,
            (bool) preg_match('/^600\d{6}$/', $n) => self::SHARED_COST,
            (bool) preg_match('/^[2346789]\d{7}$/', $n) => self::LANDLINE,
            default => null,
        };
    }

    /** E.164 form, e.g. +971501234567. */
    public static function toE164(mixed $value): ?string
    {
        return self::isValid($value) ? '+971'.self::national($value) : null;
    }

    /** Local form, e.g. 050 123 4567 or 04 123 4567. */
    public static function formatNational(mixed $value): ?string
    {
        $type = self::type($value);
        $n = self::national($value);

        return match ($type) {
            self::MOBILE => '0'.substr($n, 0, 2).' '.substr($n, 2, 3).' '.substr($n, 5),
            self::LANDLINE => '0'.$n[0].' '.substr($n, 1, 3).' '.substr($n, 4),
            self::TOLL_FREE, self::SHARED_COST => substr($n, 0, 3).' '.substr($n, 3),
            default => null,
        };
    }

    /** International form, e.g. +971 50 123 4567. */
    public static function formatInternational(mixed $value): ?string
    {
        $type = self::type($value);
        $n = self::national($value);

        return match ($type) {
            self::MOBILE => '+971 '.substr($n, 0, 2).' '.substr($n, 2, 3).' '.substr($n, 5),
            self::LANDLINE => '+971 '.$n[0].' '.substr($n, 1, 3).' '.substr($n, 4),
            self::TOLL_FREE, self::SHARED_COST => '+971 '.substr($n, 0, 3).' '.substr($n, 3),
            default => null,
        };
    }

    /**
     * The operator the mobile prefix was first assigned to.
     * Numbers can be ported between operators, so treat this as a hint only.
     */
    public static function operator(mixed $value): ?string
    {
        return self::isMobile($value) ? self::MOBILE_PREFIXES[substr(self::national($value), 0, 2)] : null;
    }

    /** The emirate for a landline area code. */
    public static function area(mixed $value): ?string
    {
        return self::type($value) === self::LANDLINE ? self::AREA_CODES[self::national($value)[0]] : null;
    }

    /** The number without the country code or trunk 0, e.g. 501234567. */
    private static function national(mixed $value): ?string
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }
        $raw = trim((string) $value);
        if ($raw === '' || preg_match('/[^\d\s().+-]/', $raw)) {
            return null;
        }
        $digits = preg_replace('/\D/', '', $raw);
        $plus = str_starts_with($raw, '+');

        if (str_starts_with($digits, '00971')) {
            $digits = substr($digits, 5);
        } elseif (str_starts_with($digits, '971') && ($plus || strlen($digits) >= 11)) {
            $digits = substr($digits, 3);
        } elseif ($plus) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits === '' ? null : $digits;
    }
}
