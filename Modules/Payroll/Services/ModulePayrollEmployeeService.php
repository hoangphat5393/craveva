<?php

declare(strict_types=1);

namespace Modules\Payroll\Services;

use App\Contracts\PayrollEmployeeContract;
use Modules\Payroll\Entities\EmployeeMonthlySalary;
use Modules\Payroll\Entities\PayrollSetting;

class ModulePayrollEmployeeService implements PayrollEmployeeContract
{
    public function getEmployeeIncrementsAndCurrency(int $employeeId, int|string|null $fallbackCurrencyId): array
    {
        if (! function_exists('module_enabled') || ! module_enabled('Payroll') || ! in_array('payroll', (array) (user_modules() ?? []), true)) {
            return [
                'increments' => collect([]),
                'currency' => $fallbackCurrencyId,
            ];
        }

        $increments = EmployeeMonthlySalary::employeeIncrements($employeeId)
            ->map(function ($increment, $index) use ($employeeId) {
                $netSalaryData = EmployeeMonthlySalary::employeeNetSalary($employeeId, $increment->date);
                $isFirst = ($index === 0);
                $netSalary = $isFirst ? $netSalaryData['initialSalary'] : $netSalaryData['netSalary'];
                $incrementAmount = $increment->amount;
                $percentIncrement = ($netSalary > 0) ? round(($incrementAmount / $netSalary) * 100) : 0;

                return [
                    'type' => 'increment',
                    'date' => $increment->date,
                    'data' => $increment,
                    'netSalary' => $netSalary,
                    'percentage' => $percentIncrement,
                ];
            });

        $payrollCurrency = PayrollSetting::with('currency')->first();
        $currency = $payrollCurrency && $payrollCurrency->currency ? $payrollCurrency->currency->id : '';

        return [
            'increments' => $increments,
            'currency' => $currency,
        ];
    }
}
