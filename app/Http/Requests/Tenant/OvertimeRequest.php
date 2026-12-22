<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class OvertimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Validated data plus the amount, which is always calculated here. */
    public function overtimeData(): array
    {
        $data = $this->validated();
        $data['amount'] = round($data['working'] * $data['rate'], 2);

        return $data;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'staff_id' => ['required', 'integer', 'exists:users,id'],
            'working' => ['required', 'integer', 'min:1'],
            'rate' => ['required', 'numeric', 'gt:0'],
        ];
    }
}
