<?php

namespace App\Http\Requests\Tenant;

use App\Models\Tenant\Salary;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Ignore service rows the user added but left empty
        $rows = collect($this->input('service_doctor') ?? [])
            ->filter(fn ($row) => filled($row['service_id'] ?? null) || filled($row['amount'] ?? null))
            ->values()
            ->all();

        $this->merge(['service_doctor' => $rows]);
    }

    public function salaryData(): array
    {
        $data = $this->validated();
        $data['service_doctor'] = Salary::toStoredServices($data['service_doctor'] ?? []);

        return $data;
    }

    public function rules(): array
    {
        // Older records can have duplicate staff or a deleted approver,
        // so those are only checked when the value is changed.
        $current = $this->route('salary') ? Salary::find($this->route('salary')) : null;
        $sameStaff = $current && $current->staff_id === (int) $this->input('staff_id');
        $sameApprover = $current && $current->approved_by === (int) $this->input('approved_by');

        return [
            'staff_id' => ['required', 'integer', 'exists:users,id', ...($sameStaff ? [] : [Rule::unique('salaries', 'staff_id')->ignore($current?->id)])],
            'base' => ['required', 'numeric', 'min:0'],
            'rate' => ['required', 'numeric', 'min:0'],
            'approved_by' => ['nullable', 'integer', ...($sameApprover ? [] : ['exists:users,id'])],
            'service_doctor' => ['present', 'array'],
            'service_doctor.*.service_id' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'service_doctor.*.type' => ['required', 'in:percent,fixed'],
            'service_doctor.*.amount' => ['required', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                $index = explode('.', $attribute)[1];
                if ($this->input("service_doctor.{$index}.type") === 'percent' && $value > 100) {
                    $fail('A percentage cannot be more than 100.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'staff_id.unique' => 'This staff member already has a salary. Edit the existing one instead.',
            'service_doctor.*.service_id.required' => 'Select a service.',
            'service_doctor.*.service_id.distinct' => 'This service is already in the list.',
            'service_doctor.*.amount.required' => 'Enter an amount.',
        ];
    }
}
