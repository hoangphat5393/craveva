<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Support\Collection;

interface PayrollEmployeeContract
{
    /**
     * Load employee salary increments and payroll currency when Payroll is enabled for the tenant.
     *
     * @return array{increments: Collection<int, array<string, mixed>>, currency: int|string|null}
     */
    public function getEmployeeIncrementsAndCurrency(int $employeeId, int|string|null $fallbackCurrencyId): array;
}
