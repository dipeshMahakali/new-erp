<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaxCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $taxCategory = $this->route('taxCategory');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tax_categories', 'name')
                    ->where(fn($query) => $query->where('company_id', session('company_id')))
                    ->ignore($taxCategory->uuid, 'uuid'), // ignore current UUID
            ],
            'type' => 'required|string|in:goods,services',
            'igst' => 'nullable|numeric|min:0|max:100',
            'cgst' => 'nullable|numeric|min:0|max:100',
            'sgst' => 'nullable|numeric|min:0|max:100',
            'zero_tax_type' => 'nullable|in:exempt,zero_rate,non_gst,nil_rated',

        ];
    }
}
