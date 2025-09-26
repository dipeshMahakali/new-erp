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
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('account_groups')->where(function ($query) {
                    return $query
                        ->where('company_id', session('company_id'))
                        ->whereNull('deleted_at');
                }),
            ],
            'uuid'       => 'required|uuid|unique:account_groups,uuid',
            'type'       => ['required', Rule::in(AccountGroup::TYPE)],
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
            'uuid.unique'         => __('messages.common.uuid'),
        ];
    }
}
