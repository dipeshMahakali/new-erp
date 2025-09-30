<?php

namespace App\Http\Requests;

use App\Support\Validation\AccountRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrokerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('bill_sundry.create');
    }

   /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules =  array_merge(
            AccountRules::generalInfo(),
            AccountRules::openingBalance(),
            AccountRules::taxDetail(),
            AccountRules::transportDetail(),
            AccountRules::bankDetail(),
            AccountRules::preferenceDetail(),
            [
                'uuid' => ['required', 'uuid', 'unique:accounts,uuid'],
                'name' => ['required', 'string', 'max:255', 
                    Rule::unique('accounts')->where(function ($query) {
                        return $query
                            ->where('company_id', session('company_id'))
                            ->whereNull('deleted_at');
                    })
                ],
            ]
        );
        
      return $rules;
    }

    public function messages(): array
    {
        return [
            'uuid' => 'This entry has already been processed. Please refresh the page to create a new one',
        ];
    }

}
