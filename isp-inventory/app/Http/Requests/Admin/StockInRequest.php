<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reference_code' => ['required', 'string', 'max:40', Rule::unique('stock_ins', 'reference_code')],
            'supplier_name' => ['nullable', 'string', 'max:150'],
            'received_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_type' => ['required', Rule::in(['tool', 'material'])],
            'items.*.tool_id' => ['nullable', 'required_if:items.*.item_type,tool', 'integer', Rule::exists('tools', 'id')->whereNull('deleted_at')],
            'items.*.material_id' => ['nullable', 'required_if:items.*.item_type,material', 'integer', Rule::exists('materials', 'id')->whereNull('deleted_at')],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
            'items.*.serials_text' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
