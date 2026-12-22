<?php

namespace App\Http\Requests\Tenant;

use App\Models\Tenant\DeductionType;
use Illuminate\Foundation\Http\FormRequest;

class DeductionTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) {
                $id = $this->route('deduction_type');
                $name = mb_strtolower($value);

                // Older data has duplicates, so an unchanged name stays editable
                if ($id && mb_strtolower((string) DeductionType::find($id)?->type) === $name) {
                    return;
                }

                if (DeductionType::whereRaw('LOWER(type) = ?', [$name])->exists()) {
                    $fail('This deduction type already exists.');
                }
            }],
        ];
    }
}
