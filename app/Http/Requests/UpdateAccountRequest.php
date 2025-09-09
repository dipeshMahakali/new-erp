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
            'company_id'        => ['required', 'exists:companies,id'],
            'account_group_id'  => ['required', 'exists:account_groups,id'],
            'code'              => [
                'nullable',
                'numeric',
                Rule::unique('accounts', 'code')->ignore($accountId)
            ],
            'name'              => ['required', 'string', 'max:255'],
            'alias'             => ['nullable', 'string', 'max:255'],
            'print_name'        => ['nullable', 'string', 'max:255'],
            'is_billwise'       => ['nullable', 'boolean'],

            // Bank Detail
            'bank_detail.beneficiary_name' => ['nullable', 'string', 'max:255'],
            'bank_detail.bank_name'        => ['nullable', 'string', 'max:255'],
            'bank_detail.bank_branch_name' => ['nullable', 'string', 'max:255'],
            'bank_detail.bank_account_number' => ['nullable', 'string', 'max:30'],
            'bank_detail.bank_ifsc'        => ['nullable', 'string', 'max:15'],
            'bank_detail.bank_account_type'=> ['nullable', Rule::in([
                'saving', 'current', 'od', 'fd', 'rd', 'cc', 'nro', 'nre', 'fcnr', 'ppf', 'escrow', 'loan', 'salary', 'demat'
            ])],

            // Tax Detail
            'tax_detail.type_of_dealer'   => ['nullable', Rule::in(['registered', 'unregistered', 'composition', 'uni_holder'])],
            'tax_detail.filing_frequency' => ['nullable', Rule::in(['not_known', 'monthly', 'quarterly'])],
            'tax_detail.gst_number'       => ['nullable', 'string', 'max:15'],
            'tax_detail.tin_number'       => ['nullable', 'string', 'max:15'],
            'tax_detail.pan_number'       => ['nullable', 'string', 'max:10'],
            'tax_detail.gst_type'         => ['nullable', Rule::in(['gst_not_applicable','gst_applicable','non_gst'])],
            'tax_detail.tax_category'     => ['nullable', 'exists:tax_categories,id'],
            'tax_detail.hsn_sac_code'     => ['nullable', 'string', 'max:20'],
            'tax_detail.itc_eligibility'  => ['nullable', Rule::in(['input_goods','input_service','capital_goods','none'])],
            'tax_detail.rcm_nature'       => ['nullable', Rule::in(['compulsory','service_import','based_on_daily_limit','not_applicable'])],

            // Contact
            'contact.postal_code'        => ['nullable', 'string', 'max:10'],
            'contact.mobile_number'   => ['nullable', 'string', 'max:15'],
            'contact.whatsapp_number' => ['nullable', 'string', 'max:15'],
            'contact.email'           => ['nullable', 'email', 'max:255'],
            'contact.address'         => ['nullable', 'string'],
            'contact.distance'        => ['nullable', 'integer', 'min:0'],
            'contact.country_id'      => ['required', 'exists:countries,id'],
            'contact.state_id'        => ['required', 'exists:states,id'],

            // Preference
            'preference.transport_mode'  => ['nullable', Rule::in(['road','air','rail','ship'])],
            'preference.sale_type_id'    => ['nullable', 'exists:sale_types,id'],
            'preference.purchase_type_id'=> ['nullable', 'exists:purchase_types,id'],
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
