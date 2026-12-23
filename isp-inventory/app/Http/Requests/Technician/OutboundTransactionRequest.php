<?php

namespace App\Http\Requests\Technician;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OutboundTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'submission_token' => ['required', 'string', 'max:64'],
            'team_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],

            'technician_ids' => ['required', 'array', 'min:1'],
            'technician_ids.*' => [
                'integer',
                Rule::exists('technicians', 'id')->where(fn($q) => $q->where('is_active', true)->whereNull('deleted_at')),
            ],

            'tools' => ['nullable', 'array'],
            'tools.*.selected' => ['nullable', 'boolean'],
            'tools.*.qty' => ['nullable', 'integer', 'min:1'],

            'materials' => ['nullable', 'array'],
            'materials.*.qty' => ['nullable', 'numeric', 'min:0'],
            'materials.*.serial_ids' => ['nullable', 'array'],
            'materials.*.serial_ids.*' => ['integer', Rule::exists('material_serials', 'id')],
            'materials.*.serials_manual' => ['nullable', 'string', 'max:4000'],
        ];
    }

    public function messages(): array
    {
        return [
            'technician_ids.required' => 'Pilih minimal satu anggota tim teknisi.',
            'technician_ids.min' => 'Pilih minimal satu anggota tim teknisi.',
        ];
    }
}
