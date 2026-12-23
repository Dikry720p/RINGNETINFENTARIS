<?php

namespace App\Http\Requests\Technician;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnToolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'submission_token' => ['required', 'string', 'max:64'],
            'technician_ids' => ['required', 'array', 'min:1'],
            'technician_ids.*' => [
                'integer',
                Rule::exists('technicians', 'id')->where(fn($q) => $q->where('is_active', true)->whereNull('deleted_at')),
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
            'returns' => ['required', 'array', 'min:1'],
            'returns.*.selected' => ['nullable', 'boolean'],
            'returns.*.qty' => ['nullable', 'integer', 'min:1'],
            'returns.*.condition' => ['nullable', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])],
            'returns.*.notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'technician_ids.required' => 'Pilih minimal satu anggota tim yang mengembalikan alat.',
            'returns.required' => 'Tidak ada daftar alat yang dikembalikan.',
        ];
    }
}
