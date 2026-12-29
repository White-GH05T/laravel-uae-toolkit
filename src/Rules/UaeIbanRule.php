<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use WhiteGhost\UaeToolkit\UaeIban;

class UaeIbanRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! UaeIban::isValid($value)) {
            $fail('uae-toolkit::validation.uae_iban')->translate();
        }
    }
}
