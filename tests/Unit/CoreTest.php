<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WhiteGhost\UaeToolkit\Aed;
use WhiteGhost\UaeToolkit\EmiratesId;
use WhiteGhost\UaeToolkit\Trn;
use WhiteGhost\UaeToolkit\UaeIban;
use WhiteGhost\UaeToolkit\UaePhone;
use WhiteGhost\UaeToolkit\Vat;

final class CoreTest extends TestCase
{
    public static function validEmiratesIds(): array
    {
        return [['784199012345676'], ['784-1990-1234567-6'], ['784 1985 1234567 3'], [' 784-1985-1234567-3 ']];
    }

    public static function invalidEmiratesIds(): array
    {
        return [['784199012345671'], ['785199012345676'], ['78419901234567'], ['784-1990-123456-76'], ['abc'], [''], [null], [784199012345676.0]];
    }

    #[DataProvider('validEmiratesIds')]
    public function test_valid_emirates_ids(string $id): void
    {
        $this->assertTrue(EmiratesId::isValid($id));
    }

    #[DataProvider('invalidEmiratesIds')]
    public function test_invalid_emirates_ids(mixed $id): void
    {
        $this->assertFalse(EmiratesId::isValid($id));
    }

    public function test_emirates_id_helpers(): void
    {
        $this->assertSame('784-1990-1234567-6', EmiratesId::format('784199012345676'));
        $this->assertSame('784199012345676', EmiratesId::normalize('784-1990-1234567-6'));
        $this->assertSame(1990, EmiratesId::year('784199012345676'));
        $this->assertSame('784-1990-*****67-6', EmiratesId::mask('784199012345676'));
        $this->assertNull(EmiratesId::format('bad'));
    }

    public static function phones(): array
    {
        return [
            ['0501234567', UaePhone::MOBILE, '+971501234567'],
            ['050 123 4567', UaePhone::MOBILE, '+971501234567'],
            ['+971 55 123 4567', UaePhone::MOBILE, '+971551234567'],
            ['00971-58-123-4567', UaePhone::MOBILE, '+971581234567'],
            ['971521234567', UaePhone::MOBILE, '+971521234567'],
            ['521234567', UaePhone::MOBILE, '+971521234567'],
            ['04 123 4567', UaePhone::LANDLINE, '+97141234567'],
            ['+97121234567', UaePhone::LANDLINE, '+97121234567'],
            ['800 4888', UaePhone::TOLL_FREE, '+9718004888'],
            ['600 522222', UaePhone::SHARED_COST, '+971600522222'],
        ];
    }

    #[DataProvider('phones')]
    public function test_phone_types(string $input, string $type, string $e164): void
    {
        $this->assertSame($type, UaePhone::type($input));
        $this->assertSame($e164, UaePhone::toE164($input));
    }

    public function test_invalid_phones(): void
    {
        foreach (['0511234567', '05012345', '+966501234567', '05O1234567', '', '01 123 4567', null] as $bad) {
            $this->assertFalse(UaePhone::isValid($bad), var_export($bad, true));
        }
    }

    public function test_phone_formatting(): void
    {
        $this->assertSame('050 123 4567', UaePhone::formatNational('+971501234567'));
        $this->assertSame('+971 50 123 4567', UaePhone::formatInternational('0501234567'));
        $this->assertSame('04 123 4567', UaePhone::formatNational('+97141234567'));
        $this->assertSame('du', UaePhone::operator('0551234567'));
        $this->assertSame('Dubai', UaePhone::area('041234567'));
        $this->assertTrue(UaePhone::isMobile('0561234567'));
        $this->assertFalse(UaePhone::isMobile('041234567'));
    }

    public function test_trn(): void
    {
        $this->assertTrue(Trn::isValid('100123456700003'));
        $this->assertSame('100123456700003', Trn::normalize('100-1234-5670-0003'));
        $this->assertFalse(Trn::isValid('10012345670000'));
        $this->assertFalse(Trn::isValid('10012345670000A'));
    }

    public function test_iban(): void
    {
        $this->assertTrue(UaeIban::isValid('AE070331234567890123456'));
        $this->assertTrue(UaeIban::isValid('ae07 0331 2345 6789 0123 456'));
        $this->assertFalse(UaeIban::isValid('AE080331234567890123456'));
        $this->assertFalse(UaeIban::isValid('GB82WEST12345698765432'));
        $this->assertSame('AE07 0331 2345 6789 0123 456', UaeIban::format('AE070331234567890123456'));
        $this->assertSame('033', UaeIban::bankCode('AE070331234567890123456'));
        $this->assertSame('1234567890123456', UaeIban::accountNumber('AE070331234567890123456'));
    }

    public function test_vat(): void
    {
        $this->assertSame(5.0, Vat::on(100));
        $this->assertSame(105.0, Vat::add(100));
        $this->assertSame(5.0, Vat::extract(105));
        $this->assertSame(100.0, Vat::remove(105));
        $this->assertSame(0.01, Vat::on('0.10'));
        $this->assertSame(1296.75, Vat::add('1,235.00'));
        $this->assertSame(['net' => 19.99, 'vat' => 1.0, 'gross' => 20.99, 'rate' => 5.0], Vat::breakdown(19.99));
        $this->assertSame(0.0, Vat::on(100, 0));
    }

    public function test_aed(): void
    {
        $this->assertSame('AED 1,234.50', Aed::format(1234.5));
        $this->assertSame('-AED 10.00', Aed::format(-10));
        $this->assertSame('1,234', Aed::format(1234, 0, false));
        $this->assertSame(1234.5, Aed::parse('AED 1,234.50'));
        $this->assertSame(99.0, Aed::parse('99 Dhs'));
        $this->assertNull(Aed::parse('abc'));
        $this->assertNotSame('', Aed::formatArabic(1234.5));
    }
}
