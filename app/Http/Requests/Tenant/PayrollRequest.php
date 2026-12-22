<?php

namespace App\Http\Requests\Tenant;

use App\Models\Tenant\Payroll;
use Illuminate\Foundation\Http\FormRequest;

class PayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'staff_id' => ['required', 'integer', 'exists:users,id'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date', function ($attribute, $value, $fail) {
                // Only new payrolls are checked, so older duplicates stay editable
                if (!$this->route('payroll') && Payroll::where('staff_id', (int) $this->input('staff_id'))
                    ->whereDate('start_date', (string) $this->input('start_date'))
                    ->whereDate('end_date', (string) $value)
                    ->exists()) {
                    $fail('This staff member already has a payroll for this period.');
                }
            }],
            'hours_worked' => ['required', 'numeric', 'min:0'],
            'recalculate' => ['sometimes', 'boolean'],
        ];
    }
}
