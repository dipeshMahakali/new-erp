<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('account.create');
    }

    public function rules(): array
    {
        return [
            // General Info
            'uuid'              => ['required', 'uuid', 'unique:accounts,uuid'],
            'account_group_id'  => ['required', 'exists:account_groups,id'],
            'name'              => ['required', 'string', 'max:255'],
            'print_name'        => ['nullable', 'string', 'max:255'],
            'city'              => ['nullable', 'string', 'max:255'],
            'address_one'       => ['nullable', 'string', 'max:255'],
            'address_two'       => ['nullable', 'string', 'max:255'],

            // Opening Balance
            'opening_balance'   => ['min:0', 'regex:/^[0-9]+$/'],

            // GST Detail (child table)
            'country'           => ['nullable', 'exists:countries,id'],
            'state'             => ['nullable', 'exists:states,id'],
            'type_of_dealer'    => ['nullable', Rule::in(['registered', 'unregistered', 'composition', 'uni_holder'])],
            'filing_frequency'  => ['nullable', Rule::in(['not_known', 'monthly', 'quarterly'])],
            'gst_number'        => ['nullable', 'string', 'size:15'], 
            'tax_category_id'   => ['nullable', 'exists:tax_categories,id'],
            'hsn_sac_code'      => ['nullable', 'string', 'max:255'],
            'itc_eligibility'   => ['nullable', Rule::in(['input_goods', 'input_service', 'capital_goods'])],
            'rcm_nature'    => ['nullable', Rule::in(['based_on_daily_limit', 'compulsory', 'service_import'])],

            // Communication Detail (child table)
            'mobile_number'     => ['nullable', 'string', 'digits_between:10,15'], 
            'pan'               => ['nullable', 'string', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'tin'               => ['nullable', 'string', 'max:20'],
            'whatsapp_number'   => ['nullable', 'string', 'digits_between:10,15'], 
            'email'             => ['nullable', 'email'],

            // Transport Detail
            'station'           => ['nullable', 'string', 'max:255'],
            'postal_code'       => ['nullable', 'string', 'digits_between:5,10'], 
            'distance'          => ['nullable', 'integer','min:0'],
            'contact_person'    => ['nullable', 'string', 'max:255'],
            'transport'         => ['nullable', 'string', 'max:255'],
            'transport_mode'    => ['nullable', Rule::in(['road', 'air', 'rail', 'ship'])], 

            // Bank Detail (child table)
            'bank_beneficiary_name' => ['nullable', 'string', 'max:255'],
            'bank_name'             => ['nullable', 'string', 'max:255'],
            'bank_branch_name'      => ['nullable', 'string', 'max:255'],
            'bank_account_number'   => ['nullable', 'string', 'max:30', 'regex:/^[0-9]+$/'], 
            'bank_ifsc'             => ['nullable', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'], 
            // 'bank_account_type'   => ['nullable', Rule::in([
            //     'saving', 'current', 'od', 'fd', 'rd', 'cc', 'nro', 'nre', 'fcnr', 'ppf', 'escrow', 'loan', 'salary', 'demat'
            // ])],

            // Voucher Detail (child table)
            'is_billwise'       => ['nullable', Rule::in(['yes', 'no'])],
            'sale_type_id'      => ['nullable', 'exists:sale_types,id'],
            'purchase_type_id'  => ['nullable', 'exists:purchase_types,id'],
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'company_id.required' => 'Company is required.',
    //         'company_id.exists'   => 'Selected company does not exist.',
    //         'account_group_id.required' => 'Account group is required.',
    //         'account_group_id.exists'   => 'Selected account group does not exist.',
    //     ];
    // }
}
