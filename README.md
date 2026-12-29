# Laravel UAE Toolkit

[![tests](https://github.com/White-GH05T/laravel-uae-toolkit/actions/workflows/tests.yml/badge.svg)](https://github.com/White-GH05T/laravel-uae-toolkit/actions/workflows/tests.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

**Live demo and docs:** [laravel-uae-toolkit.abdrahman.in](https://laravel-uae-toolkit.abdrahman.in)

The UAE-specific pieces every Laravel app in the Emirates ends up writing by hand, in one package:

- **Emirates ID**: Luhn-checked validation, formatting and masking
- **UAE phone numbers**: mobile, landline, toll-free and shared-cost, normalised to E.164
- **TRN**: Tax Registration Number format check
- **UAE IBAN**: mod-97 validation, bank code and account number
- **VAT**: 5% maths in whole fils, so totals never drift
- **AED**: formatting in English and Arabic
- **WPS SIF files**: build the salary file your bank uploads to the Wage Protection System
- **Validation rules** with English and Arabic messages

The core classes have no dependencies, so you can also use them outside Laravel.

Requires PHP 8.2+ and Laravel 12 or 13.

## Install

```bash
composer require white-gh05t/laravel-uae-toolkit
```

The service provider registers itself. To customise the messages:

```bash
php artisan vendor:publish --tag=uae-toolkit-lang
```

## Validation

```php
$request->validate([
    'emirates_id' => ['required', 'emirates_id'],
    'mobile'      => ['required', 'uae_mobile'],   // 05X only
    'phone'       => ['nullable', 'uae_phone'],    // any UAE number
    'trn'         => ['nullable', 'uae_trn'],
    'iban'        => ['required', 'uae_iban'],
]);
```

Or with rule objects:

```php
use WhiteGhost\UaeToolkit\Rules\{EmiratesIdRule, UaePhoneRule, TrnRule, UaeIbanRule};

'emirates_id' => ['required', new EmiratesIdRule],
'mobile'      => ['required', UaePhoneRule::mobile()],
```

Messages come in English and Arabic and follow the app locale. Your own `validation.uae_mobile` (or a per-field custom message) takes priority.

## Emirates ID

```php
use WhiteGhost\UaeToolkit\EmiratesId;

EmiratesId::isValid('784-1990-1234567-6');  // true (check digit passes)
EmiratesId::format('784199012345676');      // "784-1990-1234567-6"
EmiratesId::normalize('784 1990 1234567 6');// "784199012345676"
EmiratesId::mask('784199012345676');        // "784-1990-*****67-6"
EmiratesId::year('784199012345676');        // 1990
```

## Phone numbers

```php
use WhiteGhost\UaeToolkit\UaePhone;

UaePhone::toE164('050 123 4567');              // "+971501234567"
UaePhone::formatInternational('0501234567');   // "+971 50 123 4567"
UaePhone::formatNational('+97141234567');      // "04 123 4567"
UaePhone::type('800 4888');                    // "toll_free"
UaePhone::area('04 123 4567');                 // "Dubai"
UaePhone::operator('055 123 4567');            // "du"
```

Accepts `0501234567`, `501234567`, `971501234567`, `+971 50 123 4567` and `00971-50-123-4567`.

`operator()` returns the operator the prefix was first given to. Numbers can be ported, so use it as a hint, not a fact.

## TRN and IBAN

```php
use WhiteGhost\UaeToolkit\{Trn, UaeIban};

Trn::isValid('100-1234-5670-0003');            // true (15 digits)

UaeIban::isValid('AE07 0331 2345 6789 0123 456'); // true
UaeIban::format('AE070331234567890123456');       // "AE07 0331 2345 6789 0123 456"
UaeIban::bankCode('AE070331234567890123456');     // "033"
```

`Trn` checks the format only. To confirm a TRN is registered, use the FTA's TRN verification service.

## VAT and AED

```php
use WhiteGhost\UaeToolkit\{Vat, Aed};

Vat::add(100);          // 105.0
Vat::on(100);           // 5.0
Vat::extract(105);      // 5.0   (VAT inside a gross amount)
Vat::remove(105);       // 100.0 (net behind a gross amount)
Vat::breakdown(19.99);  // ['net' => 19.99, 'vat' => 1.0, 'gross' => 20.99, 'rate' => 5.0]
Vat::add(100, 0);       // zero-rated

Aed::format(1234.5);        // "AED 1,234.50"
Aed::formatArabic(1234.5);  // "1,234.50 د.إ.‏" (needs ext-intl)
Aed::parse('AED 1,234.50'); // 1234.5
```

## WPS salary file (SIF)

```php
use WhiteGhost\UaeToolkit\Wps\SifFile;

$sif = SifFile::make(
    employerId: '1234567',              // MoHRE establishment ID
    employerRoutingCode: '601010101',   // your bank's 9-digit routing code
    month: 11,
    year: 2026,
);

foreach ($employees as $e) {
    $sif->addEmployee(
        employeeId: $e->mohre_person_id,      // 14-digit ID from the labour card
        routingCode: $e->bank_routing_code,
        account: $e->iban,
        payStart: '2026-11-01',
        payEnd: '2026-11-30',
        fixedIncome: $e->basic_salary,
        variableIncome: $e->allowances,
        leaveDays: $e->unpaid_leave_days,
    );
}

$path = $sif->save(storage_path('app/wps'));  // 0000001234567261125113045.SIF
// or: Storage::put('wps/'.$sif->fileName(), $sif->toString());
```

It writes one `EDR` line per employee and the closing `SCR` line with the count and total:

```
EDR,00000000000001,000000000,AE070331234567890123456,2026-11-01,2026-11-30,30,5000.00,750.00,0
SCR,0000001234567,601010101,2026-11-25,1130,112026,1,5750.00,AED,
```

It checks routing codes, dates (same month, end after start), amounts, leave days and field lengths, and throws `InvalidArgumentException` with a clear message.

**Check your bank's guide.** Each WPS agent has small differences: some want the 16-digit account instead of the IBAN, some need an employer reference (Mashreq asks for `NONE`), some use a different file name. Use `lineEnding("\n")` if yours rejects Windows line endings.

## Testing

```bash
composer test
```

## Sources

- Emirates ID format: [Microsoft Purview, UAE identity card number](https://learn.microsoft.com/en-in/purview/sit-defn-uae-identity-card-number)
- Phone numbering: [Telephone numbers in the United Arab Emirates](https://en.wikipedia.org/wiki/Telephone_numbers_in_the_United_Arab_Emirates)
- SIF format: [Payroll Middle East](https://payrollmiddleeast.com/wps-sif-file-format-uae/), [Peko](https://peko.one/ae/blogs/wps-payroll-and-hr/sif-file-format-uae)

## License

MIT © Abdul Rahman M
