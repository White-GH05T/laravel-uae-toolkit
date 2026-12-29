<?php

declare(strict_types=1);

namespace WhiteGhost\UaeToolkit\Wps;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

/**
 * Builds a UAE Wage Protection System (WPS) Salary Information File (SIF).
 *
 * A SIF is comma-separated text: one EDR (Employee Detail Record) line per
 * employee, then one SCR (Salary Control Record) line that totals the file.
 *
 * Banks and exchange houses (WPS agents) differ in small details, such as
 * the length of the employee account field or whether an optional employer
 * reference is required, so always check your agent's own SIF guide.
 */
final class SifFile
{
    /** @var list<array<string, string|int>> */
    private array $records = [];

    private DateTimeImmutable $createdAt;

    private string $lineEnding = "\r\n";

    public function __construct(
        private readonly string $employerId,
        private readonly string $employerRoutingCode,
        private readonly string $salaryMonth,
        private readonly string $employerReference = '',
        ?DateTimeInterface $createdAt = null,
    ) {
        self::requireDigits('Employer ID', $employerId, 1, 13);
        self::requireDigits('Employer routing code', $employerRoutingCode, 9, 9);
        if (! preg_match('/^(0[1-9]|1[0-2])\d{4}$/', $salaryMonth)) {
            throw new InvalidArgumentException("Salary month must be MMYYYY, got '{$salaryMonth}'");
        }
        if (strlen($employerReference) > 35 || str_contains($employerReference, ',')) {
            throw new InvalidArgumentException('Employer reference must be at most 35 characters with no commas');
        }
        $this->createdAt = DateTimeImmutable::createFromInterface($createdAt ?? new DateTimeImmutable());
    }

    /**
     * @param  string  $employerId  MoHRE establishment ID (padded to 13 digits)
     * @param  string  $employerRoutingCode  9-digit routing code of the employer's bank
     * @param  int  $month  salary month, 1 to 12
     * @param  int  $year  salary year, e.g. 2026
     */
    public static function make(string $employerId, string $employerRoutingCode, int $month, int $year,
        string $employerReference = '', ?DateTimeInterface $createdAt = null): self
    {
        return new self($employerId, $employerRoutingCode, sprintf('%02d%04d', $month, $year), $employerReference, $createdAt);
    }

    /** Use "\n" instead of the default "\r\n" if your WPS agent asks for it. */
    public function lineEnding(string $ending): self
    {
        if (! in_array($ending, ["\r\n", "\n"], true)) {
            throw new InvalidArgumentException('Line ending must be "\r\n" or "\n"');
        }
        $this->lineEnding = $ending;

        return $this;
    }

    /**
     * Adds one employee's salary line (EDR).
     *
     * @param  string  $employeeId  14-digit MoHRE person ID from the labour card
     * @param  string  $routingCode  9-digit routing code of the employee's bank or exchange house
     * @param  string  $account  IBAN or salary card number (up to 23 characters)
     * @param  DateTimeInterface|string  $payStart  first day paid (YYYY-MM-DD)
     * @param  DateTimeInterface|string  $payEnd  last day paid, in the same month
     * @param  float|int  $fixedIncome  fixed salary for the period
     * @param  float|int  $variableIncome  allowances, overtime and other variable pay
     * @param  int  $leaveDays  days on unpaid leave in the period
     */
    public function addEmployee(
        string $employeeId,
        string $routingCode,
        string $account,
        DateTimeInterface|string $payStart,
        DateTimeInterface|string $payEnd,
        float|int $fixedIncome,
        float|int $variableIncome = 0,
        int $leaveDays = 0,
    ): self {
        self::requireDigits('Employee ID', $employeeId, 1, 14);
        self::requireDigits('Employee routing code', $routingCode, 9, 9);
        $account = strtoupper(preg_replace('/\s+/', '', $account));
        if ($account === '' || strlen($account) > 23 || ! ctype_alnum($account)) {
            throw new InvalidArgumentException("Employee account must be 1 to 23 letters or digits, got '{$account}'");
        }
        $start = self::date('Pay start date', $payStart);
        $end = self::date('Pay end date', $payEnd);
        if ($end < $start) {
            throw new InvalidArgumentException('Pay end date must not be before the pay start date');
        }
        if ($start->format('Y-m') !== $end->format('Y-m')) {
            throw new InvalidArgumentException('Pay start and end dates must be in the same month');
        }
        if ($fixedIncome < 0 || $variableIncome < 0) {
            throw new InvalidArgumentException('Income amounts must not be negative');
        }
        $days = (int) $start->diff($end)->days + 1;
        if ($leaveDays < 0 || $leaveDays > $days) {
            throw new InvalidArgumentException("Leave days must be between 0 and {$days}");
        }

        $this->records[] = [
            'employee_id' => str_pad($employeeId, 14, '0', STR_PAD_LEFT),
            'routing_code' => $routingCode,
            'account' => $account,
            'start' => $start->format('Y-m-d'),
            'end' => $end->format('Y-m-d'),
            'days' => $days,
            'fixed' => self::fils($fixedIncome),
            'variable' => self::fils($variableIncome),
            'leave' => $leaveDays,
        ];

        return $this;
    }

    public function count(): int
    {
        return count($this->records);
    }

    /** Total of all fixed and variable income, in AED. */
    public function total(): float
    {
        return array_sum(array_map(fn ($r) => $r['fixed'] + $r['variable'], $this->records)) / 100;
    }

    /** The file content: EDR lines, then the SCR line. */
    public function toString(): string
    {
        if ($this->records === []) {
            throw new InvalidArgumentException('A SIF file needs at least one employee');
        }
        $lines = [];
        $totalFils = 0;
        foreach ($this->records as $r) {
            $lines[] = implode(',', [
                'EDR', $r['employee_id'], $r['routing_code'], $r['account'], $r['start'], $r['end'],
                $r['days'], self::amount($r['fixed']), self::amount($r['variable']), $r['leave'],
            ]);
            $totalFils += $r['fixed'] + $r['variable'];
        }
        $lines[] = implode(',', [
            'SCR',
            str_pad($this->employerId, 13, '0', STR_PAD_LEFT),
            $this->employerRoutingCode,
            $this->createdAt->format('Y-m-d'),
            $this->createdAt->format('Hi'),
            $this->salaryMonth,
            count($this->records),
            self::amount($totalFils),
            'AED',
            $this->employerReference,
        ]);

        return implode($this->lineEnding, $lines).$this->lineEnding;
    }

    /**
     * The common file name pattern: 13-digit employer ID + YYMMDDHHMMSS + .SIF,
     * e.g. 0000000445776260929103000.SIF. Some agents use their own pattern.
     */
    public function fileName(): string
    {
        return str_pad($this->employerId, 13, '0', STR_PAD_LEFT).$this->createdAt->format('ymdHis').'.SIF';
    }

    /** Writes the file into a directory and returns the full path. */
    public function save(string $directory): string
    {
        $path = rtrim($directory, '/\\').DIRECTORY_SEPARATOR.$this->fileName();
        if (file_put_contents($path, $this->toString()) === false) {
            throw new InvalidArgumentException("Could not write {$path}");
        }

        return $path;
    }

    private static function requireDigits(string $label, string $value, int $min, int $max): void
    {
        if (! preg_match('/^\d{'.$min.','.$max.'}$/', $value)) {
            $size = $min === $max ? "{$max} digits" : "up to {$max} digits";
            throw new InvalidArgumentException("{$label} must be {$size}, got '{$value}'");
        }
    }

    private static function date(string $label, DateTimeInterface|string $value): DateTimeImmutable
    {
        if ($value instanceof DateTimeInterface) {
            return DateTimeImmutable::createFromInterface($value)->setTime(0, 0);
        }
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($d === false || $d->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException("{$label} must be YYYY-MM-DD, got '{$value}'");
        }

        return $d;
    }

    private static function fils(float|int $amount): int
    {
        return (int) round($amount * 100 + 1e-9, 0, PHP_ROUND_HALF_UP);
    }

    private static function amount(int $fils): string
    {
        return sprintf('%d.%02d', intdiv($fils, 100), $fils % 100);
    }
}
