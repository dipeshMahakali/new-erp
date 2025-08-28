<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // You can add policies/permissions check here
    }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'type'       => ['required', 'in:asset,liability,income,expense'],
            'parent_id'  => ['nullable', 'exists:account_groups,id'],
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
