<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PayrollEmployeeContract;

class DefaultPayrollEmployeeService implements PayrollEmployeeContract
{
    public function getEmployeeIncrementsAndCurrency(int $employeeId, int|string|null $fallbackCurrencyId): array
    {
        return [
            'increments' => collect([]),
            'currency' => $fallbackCurrencyId,
        ];
    }
}
