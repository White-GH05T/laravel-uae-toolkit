<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use WhiteGhost\UaeToolkit\EmiratesId;

class EmiratesIdRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! EmiratesId::isValid($value)) {
            $fail('uae-toolkit::validation.emirates_id')->translate();
        }
    }
}
