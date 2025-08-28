<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // You can add permission checks here
    }

    public function rules(): array
    {
        $accountGroup = $this->route('accountGroup'); // bound model from route

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('account_groups', 'name')
                    ->where(fn ($query) => $query->where('company_id', session('company_id')))
                    ->ignore($accountGroup->uuid, 'uuid'), // ignore current UUID
            ],
            'type' => [
                'required',
                'in:asset,liability,income,expense',
            ],
            'parent_id' => [
                'nullable',
                'exists:account_groups,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Account Group name is required.',
            'name.unique'    => 'This Account Group name already exists in your company.',
            'type.required'  => 'Type must be one of asset, liability, income, or expense.',
            'parent_id.exists' => 'Invalid parent group selected.',
        ];
    }
}
