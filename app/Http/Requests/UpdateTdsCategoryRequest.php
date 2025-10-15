<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\TdsCategory;

class UpdateTdsCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('payee_category.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tdsCategory = $this->route('tdsCategory');
        return [
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tds_categories', 'category_name')
                    ->where(fn($query) => $query->where('company_id', session('company_id')))
                    ->whereNull('deleted_at')
                    ->ignore($tdsCategory->uuid, 'uuid'), // ignore current UUID
            ],
            'section' => 'required',
            'description' => 'required',
            'rate' => 'required|nullable|numeric|min:0',
            'type' => ['required', Rule::in(TdsCategory::TYPES)],
            'applicable_to' => 'required',
        ];
    }
}
