<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class CommissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'staff_id' => ['required', 'integer', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'amount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_paid' => ['required', 'boolean'],
            'is_only_service' => ['required', 'boolean'],
            'is_service' => ['required', 'boolean'],
            'is_next' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
