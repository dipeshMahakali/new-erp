<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePurchaseTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('purchase_type.update');
    }

    public function rules(): array
    {
        $purchaseType = $this->route('purchaseType');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('purchase_types', 'name')
                    ->where(
                        fn($query) => $query
                            ->where('company_id', session('company_id'))
                            ->whereNull('deleted_at') // ignore soft-deleted records
                    )
                    ->ignore($purchaseType->uuid, 'uuid'), // ignore current record by UUID
            ],
            'specify_account' => 'required|string',
            'taxation_type' => 'required|string|in:taxable,exempt,reverse_charge, non_gst, zero_rated,nil_rated',
            'region' => 'required|string|in:local,inter_state',
            'igst' => 'required|numeric|max:100',
            'cgst' => 'required|numeric|max:100',
            'sgst' => 'required|numeric|max:100',
        ];
    }
}
