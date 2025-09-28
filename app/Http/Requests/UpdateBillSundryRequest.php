<?php

namespace App\Http\Requests;

use App\Models\BillSundry;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBillSundryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('bill_sundry.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('billSundry')->id ?? null;

        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('bill_sundries')->where(function ($query) {
                    return $query->where('company_id', session('company_id'))->whereNull('deleted_at');
                })->ignore($id),
            ],
            'print_name' => [
                'required',
                'string',
                'max:255',
            ],
            'bill_sundry_type' => ['required', 'string',Rule::in(BillSundry::BILL_SUNDRY_TYPE)],
            'default_value' => 'nullable|numeric',
            'bill_sundry_amount_round_off' => ['required', Rule::in(BillSundry::BILL_SUNDRY_AMOUNT_ROUND_OFF)],
            'uuid' => 'required',
            'purchase_adjust_in_amount' => ['required', Rule::in(BillSundry::PURCHASE_ADJUST_IN_AMOUNT)],
            'purchase_adjust_in_party_amount' => ['required', Rule::in(BillSundry::PURCHASE_ADJUST_IN_PARTY_AMOUNT)],
            'sale_adjust_in_amount' => ['required', Rule::in(BillSundry::SALE_ADJUST_IN_AMOUNT)],
            'sale_adjust_in_party_amount' => ['required', Rule::in(BillSundry::SALE_ADJUST_IN_PARTY_AMOUNT)],
        ];

        if ($this->input('purchase_adjust_in_amount') === 'no') {
            $rules['purchase_account_type'] = ['required', Rule::in(BillSundry::PURCHASE_ACCOUNT_TYPE)];
        }

        if ($this->input('sale_adjust_in_amount') === 'no') {
            $rules['sale_account_type'] = ['required', Rule::in(BillSundry::SALE_ACCOUNT_TYPE)];
        }

        if (
            ($this->input('purchase_adjust_in_amount') === 'yes') 
            xor 
            ($this->input('purchase_adjust_in_party_amount') === 'yes')
        ) {
            $rules['purchase_post_over_and_above'] = ['required', Rule::in(BillSundry::PURCHASE_POST_OVER_AND_ABOVE)];
        }

        if (
            ($this->input('sale_adjust_in_amount') === 'yes') 
            xor 
            ($this->input('sale_adjust_in_party_amount') === 'yes')
        ) {
            $rules['sale_post_over_and_above'] = ['required', Rule::in(BillSundry::SALE_POST_OVER_AND_ABOVE)];
        }

        if ($this->input('purchase_adjust_in_party_amount') === 'no') {
            $rules['purchase_party_account_type'] = ['required', Rule::in(BillSundry::PURCHASE_PARTY_ACCOUNT_TYPE)];
        }

        if ($this->input('sale_adjust_in_party_amount') === 'no') {
            $rules['sale_party_account_type'] = ['required', Rule::in(BillSundry::SALE_PARTY_ACCOUNT_TYPE)];
        }

        if ($this->input('purchase_adjust_in_amount') === 'no' && $this->input('purchase_account_type') === 'specify_account') {
            $rules['purchase_account_id'] = 'required|integer|exists:accounts,id';
        }

        if ($this->input('sale_adjust_in_amount') === 'no' && $this->input('sale_account_type') === 'specify_account') {
            $rules['sale_account_id'] = 'required|integer|exists:accounts,id';
        }

        if ($this->input('purchase_adjust_in_party_amount') === 'no') {
            $rules['purchase_account_type'] = ['required', Rule::in(BillSundry::PURCHASE_ACCOUNT_TYPE)];
        }
    
        if ($this->input('sale_adjust_in_party_amount') === 'no') {
            $rules['sale_account_type'] = ['required', Rule::in(BillSundry::SALE_ACCOUNT_TYPE)];
        }
        
        if ($this->input('purchase_party_account_type') === 'specify_account') {
            $rules['purchase_party_account_id'] = 'required|integer|exists:accounts,id';
        }
    
        if ($this->input('sale_party_account_type') === 'specify_account') {
            $rules['sale_party_account_id'] = 'required|integer|exists:accounts,id';
        }
    
        return $rules;

    }

    public function messages(): array
    {
        return [
            'uuid.required'  => 'Form id is require.',
        ];
    }
}
