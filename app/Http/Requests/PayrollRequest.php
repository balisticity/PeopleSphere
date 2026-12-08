<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'hr']);
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'period_start' => [
                'required', 'date',
                Rule::unique('payrolls')
                    ->where(fn ($q) => $q->where('employee_id', $this->employee_id))
                    ->ignore($this->route('payroll')),
            ],
            'period_end' => 'required|date|after_or_equal:period_start',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,paid',
            'remarks' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'period_start.unique' => 'A payroll record for this employee and period already exists.',
        ];
    }
}