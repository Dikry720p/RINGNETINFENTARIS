<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materialId = $this->route('material')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('materials', 'code')->ignore($materialId)->withoutTrashed(),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'unit' => ['required', Rule::in(['Unit', 'Pcs', 'Meter', 'Roll', 'Box'])],
            'stock_qty' => ['required', 'numeric', 'min:0'],
            'min_stock_qty' => ['required', 'numeric', 'min:0'],
            'requires_serial' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'requires_serial' => $this->boolean('requires_serial'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
