<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Tests\Feature;

use Illuminate\Support\Facades\Validator;
use Orchestra\Testbench\TestCase;
use WhiteGhost\UaeToolkit\Rules\EmiratesIdRule;
use WhiteGhost\UaeToolkit\Rules\TrnRule;
use WhiteGhost\UaeToolkit\Rules\UaeIbanRule;
use WhiteGhost\UaeToolkit\Rules\UaePhoneRule;
use WhiteGhost\UaeToolkit\UaeToolkitServiceProvider;

final class ValidationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [UaeToolkitServiceProvider::class];
    }

    private const GOOD = [
        'eid' => '784-1990-1234567-6',
        'phone' => '04 123 4567',
        'mobile' => '0501234567',
        'trn' => '100123456700003',
        'iban' => 'AE070331234567890123456',
    ];

    private const BAD = [
        'eid' => '784-1990-1234567-1',
        'phone' => '0111234567',
        'mobile' => '04 123 4567',
        'trn' => '123',
        'iban' => 'AE080331234567890123456',
    ];

    public function test_string_rules(): void
    {
        $rules = ['eid' => 'emirates_id', 'phone' => 'uae_phone', 'mobile' => 'uae_mobile', 'trn' => 'uae_trn', 'iban' => 'uae_iban'];

        $this->assertTrue(Validator::make(self::GOOD, $rules)->passes());

        $v = Validator::make(self::BAD, $rules);
        $this->assertTrue($v->fails());
        $this->assertSame(array_keys(self::BAD), array_keys($v->errors()->toArray()));
        $this->assertSame('The eid must be a valid Emirates ID number (784-YYYY-NNNNNNN-C).', $v->errors()->first('eid'));
    }

    public function test_rule_objects(): void
    {
        $rules = [
            'eid' => [new EmiratesIdRule()],
            'phone' => [new UaePhoneRule()],
            'mobile' => [UaePhoneRule::mobile()],
            'trn' => [new TrnRule()],
            'iban' => [new UaeIbanRule()],
        ];

        $this->assertTrue(Validator::make(self::GOOD, $rules)->passes());

        $v = Validator::make(self::BAD, $rules);
        $this->assertCount(5, $v->errors()->toArray());
        $this->assertSame('The mobile must be a valid UAE mobile number (05X XXX XXXX).', $v->errors()->first('mobile'));
    }

    public function test_arabic_messages(): void
    {
        $this->app->setLocale('ar');
        $v = Validator::make(['trn' => '1'], ['trn' => 'uae_trn']);

        $this->assertStringContainsString('رقم تسجيل ضريبي', $v->errors()->first('trn'));
    }

    public function test_app_can_override_message(): void
    {
        $v = Validator::make(['trn' => '1'], ['trn' => 'uae_trn'], ['trn.uae_trn' => 'Bad TRN']);

        $this->assertSame('Bad TRN', $v->errors()->first('trn'));
    }
}
