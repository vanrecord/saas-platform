<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Required because the column is not nullable
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'note' => ['required', 'string'],
            'paid_by' => ['nullable', 'integer', 'exists:users,id'],
            'reference' => ['nullable', 'string', 'max:255'],
        ];
    }
}
