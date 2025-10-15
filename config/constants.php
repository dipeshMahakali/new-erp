<?php

return [
    'tax_category_types' => [
        'goods' => 'Goods',
        'services' => 'Service',
    ],
    'zero_rate_tax_type' => [
        'exempt' => 'Exempt',
        'zero_rated' => 'Zero Rated',
        'non_gst' => 'Non-GST',
        'nil_rated' => 'Nil Rated',
    ],
    'gender'=>[
        'male'=>'Male',
        'female'=>'Female',
        'other'=>'Others'
    ],
    'bank_name' => [
      '1' => 'HDFC Bank',
      '2' => 'AXIS Bank',
      '3' => 'Bank Of Baroda',
      '4' => 'State Bank Of India'
    ],
    'rtgs_name' => [
      '1' => 'HDFC RTGS Form',
      '2' => 'AXIS RTGS Form',
      '3' => 'BOB RTGS Form',
      '4' => 'SBI RTGS Form',
    ],
    'cheque_name' => [
      '1' => 'HDFC Cheque',
      '2' => 'AXIS Cheque',
      '3' => 'BOB Cheque',
      '4' => 'SBI Cheque',
    ],
    'account_group_types' => [
        'asset' => 'Asset',
        'liability' => 'Liability',
        'income' => 'Income',
        'expense' => 'Expense',
    ],
    'type_of_dealer' => [
        'registered' => 'Registered',
        'unregistered' => 'Unregistered',
        'composition' => 'Composition',
        'uni_holder' => 'UIN Holder',
    ],
    'filing_frequency' => [
        'not_known' => 'Not Known',
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly',
    ],
    'transport_modes' => [
        'road' => 'Road',
        'air' => 'Air',
        'rail' => 'Rail',
        'ship' => 'Ship',
    ],
    'is_bill_wise' => [
        'yes' => 'Yes',
        'no' => 'No',
    ],
    'bank_account_types' => [
        'saving' => 'Saving',
        'current' => 'Current',
        'od' => 'Overdraft',
        'fd' => 'Fixed Deposit',
        'rd' => 'Recurring Deposit',
        'cc' => 'Cash Credit',
        'nro' => 'NRO',
        'nre' => 'NRE',
        'fcnr' => 'FCNR',
        'ppf' => 'PPF',
        'escrow' => 'Escrow',
        'loan' => 'Loan',
        'salary' => 'Salary',
        'demat' => 'Demat',
    ],
    'itc_eligibility' => [
        'input_goods' => 'Input Goods',
        'input_service' => 'Input Service',
        'capital_goods' => 'Capital Goods',
    ],
    'rcm_nature' => [
        'based_on_daily_limit' => 'Based on Daily Limit',
        'compulsory' => 'Compulsory(Reg. Dealer)',
        'service_import' => 'Service Import',
    ],

    'gst_type' => [
        'gst_applicable' => 'GST Applicable',
        'gst_not_applicable' => 'GST Not Applicable',
        'non_gst' => 'Non GST',
    ],

    'tax_type' => [
        'igst' => 'IGST',
        'cgst' => 'CGST',
        'sgst' => 'SGST',
        'professional_tax' => 'Professional Tax',
    ],

    'account_type' => [
        'account' => 'Account',
        'supplier' => 'Supplier',
        'customer' => 'Customer',
    ],
    'is_maintain_stock_balance' => [
        'yes' => 'Yes',
        'no' => 'No',
    ],
    'bill_sundry_nature' => [
        'other' => 'Other',
        'sgst' => 'SGST',
        'cgst' => 'CGST',
        'igst' => 'IGST',
        'round_off' => 'Round Off',
    ],
    'bill_sundry_type' => [
        'additive' => 'Additive',
        'subtractive' => 'Subtractive',
    ],
    'sale_adjust_in_amount' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],
    'purchase_adjust_in_amount' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],
    'purchase_adjust_in_party_amount' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],
    'sale_adjust_in_party_amount' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],
    'bill_sundry_amount_round_off' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],

    'purchase_post_over_and_above' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],
    'purchase_account_type' => [
        'specify_account' => 'Specify Account hear',
        'specify_account_in_voucher' => 'Specify Account in Voucher'
    ],
    'purchase_party_account_type' => [
        'specify_account' => 'Specify Account hear',
        'specify_account_in_voucher' => 'Specify Account in Voucher'
    ],

    'sale_post_over_and_above' => [
        'yes' => 'Yes',
        'no' => 'No'
    ],
    'sale_account_type' => [
        'specify_account' => 'Specify Account hear',
        'specify_account_in_voucher' => 'Specify Account in Voucher'
    ],
    'sale_party_account_type' => [
        'specify_account' => 'Specify Account hear',
        'specify_account_in_voucher' => 'Specify Account in Voucher'
    ],
    'bill_sundry_nature' => [
        'gst' => 'GST',
        'other' => 'Other',
        'tds' => 'TDS'
    ],
    'sale_taxation_types' => [
        'taxable' => 'Taxable',
        'exempt' => 'Exempt',
        'nil_rated' => 'Nil Rated',
        'zero_rated' => 'Zero Rated',
        'non_gst' => 'Non-GST',
    ],

    'sale_transaction_types' => [
        'domestic' => 'Domestic',
        'export' => 'Export',
    ],
    'sale_regions' => [
        'local' => 'Local',
        'interstate' => 'Inter State',
    ],
    'purchase_taxation_types' => [
        'taxable' => 'Taxable',
        'exempt' => 'Exempt',
        'nil_rated' => 'Nil Rated',
        'zero_rated' => 'Zero Rated',
        'non_gst' => 'Non-GST'
    ],
    'purchase_transaction_types' => [
        'domestic' => 'Domestic',
        'import' => 'Import',
    ],
    'purchase_regions' => [
        'local' => 'Local',
        'interstate' => 'Inter State',
    ],
    'party_type' => [
        'account' => 'Account',
        'supplier' => 'Supplier',
        'customer' => 'Customer',
    ],

    'tds_category_types' => [
        'tds' => 'TDS',
        'tcs' => 'TCS',
        'higher' => 'HIGHER',
    ],
    'applicable_to' => [
        'individual' => 'Individual',
        'both' => 'Both',
        'company' => 'Company',
    ],

];
