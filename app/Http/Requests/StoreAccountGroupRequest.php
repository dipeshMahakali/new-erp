<?php

namespace App\Http\Requests;

use App\Models\AccountGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('account_group.create');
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
                'nullable',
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
