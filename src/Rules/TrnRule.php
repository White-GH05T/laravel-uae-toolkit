<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use WhiteGhost\UaeToolkit\Trn;

class TrnRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Trn::isValid($value)) {
            $fail('uae-toolkit::validation.uae_trn')->translate();
        }
    }
}
