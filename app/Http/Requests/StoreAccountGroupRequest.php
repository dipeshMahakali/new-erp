<?php

namespace App\Http\Requests;

use App\Models\AccountGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // You can add policies/permissions check here
    }

    public function rules(): array
    {
        $companyId = session('company_id');

        return [
            'name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('account_groups')->where(function ($query) use ($companyId) {
                    return $query->where('company_id', $companyId);
                }),
            ],
            'type'       => ['required', 'in:asset,liability,income,expense'],
            'parent_id' => [
                'required',
                'nullable',
                function ($attribute, $value, $fail) {
                    
                    if ($value === 0 || $value === '0') {
                        return;
                    }
                    
                    if (!AccountGroup::where('id', $value)->exists()) {
                        $fail('The selected parent group is invalid.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Account Group name is required.',
            'type.required'       => 'Type must be one of asset, liability, income, or expense.',
        ];
    }
}
