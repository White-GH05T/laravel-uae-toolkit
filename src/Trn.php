<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

/**
 * UAE Tax Registration Number (TRN) issued by the Federal Tax Authority.
 *
 * A TRN is 15 digits. This checks the format only; to confirm that a TRN is
 * actually registered, use the FTA's online TRN verification service.
 */
final class Trn
{
    public static function isValid(mixed $value): bool
    {
        return self::normalize($value) !== null;
    }

    /** The 15 digits with spaces and dashes removed, or null. */
    public static function normalize(mixed $value): ?string
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }
        $value = trim((string) $value);
        if (! preg_match('/^[\d\s-]+$/', $value)) {
            return null;
        }
        $digits = preg_replace('/\D/', '', $value);

        return strlen($digits) === 15 ? $digits : null;
    }
}
