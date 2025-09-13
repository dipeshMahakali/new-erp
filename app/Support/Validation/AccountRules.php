<?php

namespace App\Support\Validation;

use Illuminate\Validation\Rule;

class AccountRules
{

    public static function generalInfo(): array
    {
        return [
            'account_group_id'  => ['required', 'exists:account_groups,id'],
            'print_name'        => ['nullable', 'string', 'max:255'],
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
        ];
    }


    public static function openingBalance(): array
    {
        return [
            'opening_balance'   => ['nullable', 'numeric', 'min:0'],
            'opening_type'      => ['nullable', Rule::in(['D', 'C'])],
        ];
    }


    public static function taxDetail(): array
    {
        return [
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
            'gst_type'          => ['nullable', Rule::in(['gst_applicable', 'gst_not_applicable', 'non_gst'])],
        ];
    }


    public static function transportDetail(): array
    {
        return [
            'station'           => ['nullable', 'string', 'max:255'],
            'distance'          => ['nullable', 'integer', 'min:0'],
            'contact_person'    => ['nullable', 'string', 'max:255'],
            'transport'         => ['nullable', 'string', 'max:255'],
            'transport_mode'    => ['nullable', Rule::in(['road', 'air', 'rail', 'ship'])],
        ];
    }


    public static function bankDetail(): array
    {
        return [
            'bank_beneficiary_name' => ['nullable', 'string', 'max:255'],
            'bank_name'             => ['nullable', 'string', 'max:255'],
            'bank_branch_name'      => ['nullable', 'string', 'max:255'],
            'bank_account_number'   => ['nullable', 'string', 'max:64'],
            'is_default_bank'       => ['nullable', 'boolean'],
            'rtgs_form_id'          => ['nullable'],
            'bank_ifsc'             => ['nullable', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
        ];
    }


    public static function preferenceDetail(): array
    {
        return [
            'sale_type_id'      => ['nullable', 'exists:sale_types,id'],
            'purchase_type_id'  => ['nullable', 'exists:purchase_types,id'],
            'credit_limit'      => ['nullable', 'numeric', 'min:0'],
            'credit_days'       => ['nullable', 'integer', 'min:0'],
        ];
    }
}
