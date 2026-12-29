<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Tests\Unit;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WhiteGhost\UaeToolkit\Wps\SifFile;

final class SifFileTest extends TestCase
{
    private function sample(): SifFile
    {
        return SifFile::make('1234567', '601010101', 11, 2026, 'NOV PAYROLL', new DateTimeImmutable('2026-11-25 11:30:45'))
            ->addEmployee('1', '000000000', 'AE070331234567890123456', '2026-11-01', '2026-11-30', 5000, 750)
            ->addEmployee('10012345678901', '000000000', '1234567890123456', '2026-11-01', '2026-11-30', 3200.004, 0, 2);
    }

    public function test_builds_edr_and_scr_lines(): void
    {
        $lines = explode("\r\n", rtrim($this->sample()->toString(), "\r\n"));

        $this->assertSame([
            'EDR,00000000000001,000000000,AE070331234567890123456,2026-11-01,2026-11-30,30,5000.00,750.00,0',
            'EDR,10012345678901,000000000,1234567890123456,2026-11-01,2026-11-30,30,3200.00,0.00,2',
            'SCR,0000001234567,601010101,2026-11-25,1130,112026,2,8950.00,AED,NOV PAYROLL',
        ], $lines);
    }

    public function test_file_name_and_totals(): void
    {
        $sif = $this->sample();
        $this->assertSame('0000001234567261125113045.SIF', $sif->fileName());
        $this->assertSame(2, $sif->count());
        $this->assertSame(8950.0, $sif->total());
    }

    public function test_unix_line_endings(): void
    {
        $this->assertStringNotContainsString("\r", $this->sample()->lineEnding("\n")->toString());
    }

    public function test_partial_month(): void
    {
        $out = SifFile::make('1', '601010101', 2, 2028)
            ->addEmployee('1', '601010101', 'AE070331234567890123456', '2028-02-15', '2028-02-29', 1000)
            ->toString();
        $this->assertStringContainsString(',2028-02-15,2028-02-29,15,1000.00,0.00,0', $out);
    }

    public function test_save_writes_file(): void
    {
        $dir = sys_get_temp_dir();
        $path = $this->sample()->save($dir);
        $this->assertFileExists($path);
        $this->assertStringEndsWith('.SIF', $path);
        unlink($path);
    }

    /** @return array<string, array{callable}> */
    public static function badInputs(): array
    {
        $ok = fn () => SifFile::make('1', '601010101', 11, 2026);

        return [
            'empty file' => [fn () => $ok()->toString()],
            'bad routing' => [fn () => $ok()->addEmployee('1', '12345', 'AE070331234567890123456', '2026-11-01', '2026-11-30', 1)],
            'cross month' => [fn () => $ok()->addEmployee('1', '601010101', 'AE070331234567890123456', '2026-11-20', '2026-12-05', 1)],
            'end before start' => [fn () => $ok()->addEmployee('1', '601010101', 'AE070331234567890123456', '2026-11-20', '2026-11-05', 1)],
            'bad date' => [fn () => $ok()->addEmployee('1', '601010101', 'AE070331234567890123456', '2026-11-31', '2026-11-30', 1)],
            'negative pay' => [fn () => $ok()->addEmployee('1', '601010101', 'AE070331234567890123456', '2026-11-01', '2026-11-30', -1)],
            'too many leave days' => [fn () => $ok()->addEmployee('1', '601010101', 'AE070331234567890123456', '2026-11-01', '2026-11-10', 1, 0, 11)],
            'long account' => [fn () => $ok()->addEmployee('1', '601010101', str_repeat('1', 24), '2026-11-01', '2026-11-30', 1)],
            'employee id too long' => [fn () => $ok()->addEmployee('123456789012345', '601010101', 'AE070331234567890123456', '2026-11-01', '2026-11-30', 1)],
            'bad month' => [fn () => SifFile::make('1', '601010101', 13, 2026)],
            'comma in reference' => [fn () => SifFile::make('1', '601010101', 11, 2026, 'A,B')],
        ];
    }

    #[DataProvider('badInputs')]
    public function test_rejects_bad_input(callable $build): void
    {
        $this->expectException(InvalidArgumentException::class);
        $build();
    }
}
