<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ToolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $toolId = $this->route('tool')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('tools', 'code')->ignore($toolId)->withoutTrashed(),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'brand' => ['nullable', 'string', 'max:100'],
            'model_type' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:120'],
            'available_qty' => ['required', 'integer', 'min:0'],
            'borrowed_qty' => ['required', 'integer', 'min:0'],
            'damaged_qty' => ['required', 'integer', 'min:0'],
            'maintenance_qty' => ['required', 'integer', 'min:0'],
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])],
            'availability_status' => ['required', Rule::in(['tersedia', 'dipinjam', 'rusak', 'dalam_perawatan'])],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'borrowed_qty' => $this->input('borrowed_qty', 0),
            'damaged_qty' => $this->input('damaged_qty', 0),
            'maintenance_qty' => $this->input('maintenance_qty', 0),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
