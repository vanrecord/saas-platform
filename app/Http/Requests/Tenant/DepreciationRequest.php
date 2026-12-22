<?php

namespace App\Http\Requests\Tenant;

class DepreciationRequest extends ExpenseRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'term' => ['required', 'integer', 'min:1', 'max:600'],
        ];
    }
}
