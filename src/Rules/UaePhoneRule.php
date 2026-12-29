<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use WhiteGhost\UaeToolkit\UaePhone;

class UaePhoneRule implements ValidationRule
{
    /** @param  bool  $mobileOnly  accept only mobile numbers (05X) */
    public function __construct(private readonly bool $mobileOnly = false)
    {
    }

    public static function mobile(): self
    {
        return new self(mobileOnly: true);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->mobileOnly && ! UaePhone::isMobile($value)) {
            $fail('uae-toolkit::validation.uae_mobile')->translate();
        } elseif (! $this->mobileOnly && ! UaePhone::isValid($value)) {
            $fail('uae-toolkit::validation.uae_phone')->translate();
        }
    }
}
