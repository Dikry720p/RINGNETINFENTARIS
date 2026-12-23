<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'verification_status' => ['required', Rule::in(['approved', 'damaged', 'maintenance'])],
            'condition_on_return' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
