<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('account.update');
    }

    public function rules(): array
    {
        $accountId = $this->route('account')->id ?? null;
        return [
            // Core account fields
            'uuid' => [
                'required',
                'uuid',
                Rule::unique('accounts', 'uuid')->ignore($accountId),
            ],
            'account_group_id'  => ['required', 'exists:account_groups,id'],
            'name' => [
                        'required',
                        'string',
                        'max:255',
                        Rule::unique('accounts', 'name')->ignore($accountId)
                    ],
            'print_name'        => ['required','nullable', 'string', 'max:255'],
            'city'              => ['nullable', 'string', 'max:255'],
            'address_one'       => ['nullable', 'string', 'max:255'],
            'address_two'       => ['nullable', 'string', 'max:255'],
            'postal_code'       => ['nullable', 'string', 'digits_between:5,10'], 
            'country_id'        => ['nullable', 'exists:countries,id'],
            'state_id'          => ['nullable', 'exists:states,id'],
            'mobile_number'     => ['nullable', 'string', 'digits_between:10,15'], 
            'whatsapp_number'   => ['nullable', 'string', 'digits_between:10,15'], 
            'email'             => ['nullable', 'email'],
            'is_billwise'       => ['nullable', Rule::in(['yes', 'no'])],


            // Opening Balance (child Table) => account_opening_balances table
            'opening_balance'   => ['min:0','numeric'],
            'opening_type'      => ['nullable', Rule::in(['D', 'C'])],

            // Tax Detail (child table) => account_tax_details table
            'type_of_dealer'    => ['nullable', Rule::in(['registered', 'unregistered', 'composition', 'uni_holder'])],
            'filing_frequency'  => ['nullable', Rule::in(['not_known', 'monthly', 'quarterly'])],
            'gst_number'        => ['nullable', 'string', 'size:15'], 
            'tax_category_id'   => ['nullable', 'exists:tax_categories,id'],
            'hsn_sac_code'      => ['nullable', 'string', 'max:255'],
            'itc_eligibility'   => ['nullable', Rule::in(['input_goods', 'input_service', 'capital_goods'])],
            'rcm_nature'        => ['nullable', Rule::in(['based_on_daily_limit', 'compulsory', 'service_import'])],
            'pan'               => ['nullable', 'string', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'tin'               => ['nullable', 'string', 'max:20'],
            'gst_status'        => ['nullable', Rule::in(['active', 'inactive', 'cancelled', 'pending'])],
            'tax_type'          => ['nullable', Rule::in(['igst', 'cgst', 'sgst', 'professional_tax'])],


            // Transport Detail => account_transport_details table
            'station'           => ['nullable', 'string', 'max:255'],
            'distance'          => ['nullable', 'integer','min:0'],
            'contact_person'    => ['nullable', 'string', 'max:255'],
            'transport'         => ['nullable', 'string', 'max:255'],
            'transport_mode'    => ['nullable', Rule::in(['road', 'air', 'rail', 'ship'])], 

            // Bank Detail (child table) => account_bank_details table
            'bank_beneficiary_name' => ['nullable', 'string', 'max:255'],
            'bank_name'             => ['nullable', 'string', 'max:255'],
            'bank_branch_name'      => ['nullable', 'string', 'max:255'],
            'bank_account_number'   => ['nullable', 'string', 'max:64'], 
            'is_default_bank'       => ['nullable', 'boolean'],
            'rtgs_form_id'          => ['nullable'],
            'bank_ifsc'             => ['nullable', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'], 
            // 'bank_account_type'   => ['nullable', Rule::in([
            //     'saving', 'current', 'od', 'fd', 'rd', 'cc', 'nro', 'nre', 'fcnr', 'ppf', 'escrow', 'loan', 'salary', 'demat'
            // ])],

            // Preference Detail (child table) => account_preferences table
           
            'sale_type_id'      => ['nullable', 'exists:sale_types,id'],
            'purchase_type_id'  => ['nullable', 'exists:purchase_types,id'],
            'credit_limit'      => ['nullable', 'numeric', 'min:0'],
            'credit_days'       => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'UUID is required.',
            'uuid.uuid'     => 'UUID must be valid.',
            'uuid.unique'   => 'UUID already exists.',
            'company_id.required' => 'Company is required.',
            'company_id.exists'   => 'Selected company does not exist.',
            'account_group_id.required' => 'Account group is required.',
            'account_group_id.exists'   => 'Selected account group does not exist.',
        ];
    }
}
