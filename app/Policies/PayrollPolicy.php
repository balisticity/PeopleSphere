<?php

namespace App\Policies;

use App\Models\Payroll;
use App\Models\User;

class PayrollPolicy
{
    public function view(User $user, Payroll $payroll): bool
    {
        if (in_array($user->role, ['admin', 'hr'])) {
            return true;
        }

        return $user->employee
            && $payroll->employee_id === $user->employee->id
            && $payroll->status === 'paid';
    }
}