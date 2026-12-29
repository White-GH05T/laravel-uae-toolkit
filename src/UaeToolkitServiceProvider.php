<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class UaeToolkitServiceProvider extends ServiceProvider
{
    /** String rule name => check. */
    private const RULES = [
        'emirates_id' => [EmiratesId::class, 'isValid'],
        'uae_phone' => [UaePhone::class, 'isValid'],
        'uae_mobile' => [UaePhone::class, 'isMobile'],
        'uae_trn' => [Trn::class, 'isValid'],
        'uae_iban' => [UaeIban::class, 'isValid'],
    ];

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'uae-toolkit');

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/uae-toolkit'),
        ], 'uae-toolkit-lang');

        foreach (self::RULES as $name => $check) {
            Validator::extend($name, fn ($attribute, $value) => $check($value));
            // Use the package's message unless the app defines its own "validation.{rule}".
            Validator::replacer($name, fn ($message, $attribute, $rule, $parameters, $validator) => $message === "validation.{$name}"
                ? __("uae-toolkit::validation.{$name}", ['attribute' => $validator->getDisplayableAttribute($attribute)])
                : $message);
        }
    }
}
