<?php

namespace App\Http\Requests;

use App\Models\PurchaseOrder;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('purchase_order.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'uuid'                      => ['required', 'uuid', 'unique:vouchers,uuid'],
            'account_id'                => ['required','exists:accounts,id',],
            'order_date'                => ['required', 'date', 'date_format:Y-m-d', 'before_or_equal:due_date'],
            'contract_number'           => ['nullable', 'string', 'max:255'],
            'due_date'                  => ['nullable', 'date', 'date_format:Y-m-d', 'after_or_equal:order_date'],
            'broker_id'                 => ['required', 'exists:accounts,id'],
            'destination_id'            => ['nullable', 'exists:destinations,id'],
            'delivery_days'             => ['numeric', 'min:0'],
            'remarks'                   => ['nullable', 'string', 'max:1000'],
            'items'                     => ['required', 'array', 'min:1'],
            'items.*.item_id'           => ['required', 'exists:items,id'],
            'items.*.quantity'          => ['required', 'numeric', 'min:0.01'],
            'items.*.rate'              => ['required', 'numeric', 'min:0.01'],
            'items.*.inclusive_rate'    => ['nullable', 'numeric', 'min:0.01'],
            'items.*.amount'            => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_name'         => ['required', 'string', 'max:100'],
        ];
    }



    public function messages(): array
    {
        return [
            'uuid.unique'  => __('messages.common.uuid'),
        ];
    }
}
