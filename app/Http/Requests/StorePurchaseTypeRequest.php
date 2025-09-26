<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('purchase_type.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('purchase_types')->where(function ($query) {
                    return $query
                        ->where('company_id', session('company_id'))
                        ->whereNull('deleted_at');
                }),
            ],
            'uuid' => 'required|uuid|unique:purchase_types,uuid',
            'specify_account' => 'required|string',
            'taxation_type' => 'required|string|in:taxable,exempt,reverse_charge, non_gst, zero_rated,nil_rated',
            'region' => 'required|string|in:local,inter_state',

            'sgst' => [
                Rule::requiredIf(fn() => $this->input('region') === 'local'),
                'nullable',
                'numeric',
            ],

            'cgst' => [
                Rule::requiredIf(fn() => $this->input('region') === 'inter_state'),
                'nullable',
                'numeric',
            ],

            'igst' => [
                Rule::requiredIf(fn() => $this->input('region') === 'inter_state'),
                'nullable',
                'numeric',
            ],


        ];
    }



    public function messages(): array
    {
        return [
            'uuid.unique'  => __('messages.common.uuid'),
        ];
    }
}
