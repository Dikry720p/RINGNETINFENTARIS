<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_type' => ['required', Rule::in(['tool', 'material'])],
            'tool_id' => ['nullable', 'required_if:item_type,tool', 'integer', Rule::exists('tools', 'id')->whereNull('deleted_at')],
            'material_id' => ['nullable', 'required_if:item_type,material', 'integer', Rule::exists('materials', 'id')->whereNull('deleted_at')],
            'qty_after' => ['required', 'numeric', 'min:0'],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }
}
