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
            'uuid'                      => ['required', 'uuid', 'unique:purchase_orders,uuid'],
            'account_id'                => ['bail', 'required', 'exists:accounts,id'], //bail to stop further validation after first failure
            'order_date'                => ['required', 'date', 'date_format:Y-m-d', 'before_or_equal:due_date'],
            'contract_number'           => ['nullable', 'string', 'max:255'],
            'due_date'                  => ['nullable', 'date', 'date_format:Y-m-d', 'after_or_equal:order_date'],
            'broker_id'                 => ['required', 'exists:accounts,id'],
            'destination_id'            => ['required','nullable', 'exists:destinations,id'],
            'delivery_days'             => ['numeric', 'min:0'],
            'remarks'                   => ['nullable', 'string', 'max:1000'],
            'items'                     => ['required', 'array', 'min:1'],
            'items.*.item_id'           => ['required','exists:items,id','distinct'],
            'items.*.quantity'          => ['required', 'numeric', 'min:0.01'],
            'items.*.rate'              => ['required', 'numeric', 'min:0.01'],
            'items.*.inclusive_rate'    => ['nullable', 'numeric', 'min:0.01'],
            'items.*.amount'            => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_name'         => ['required', 'string', 'max:100'],
            'items.*.condition_id'      => ['nullable', 'exists:conditions,id'],
        ];
    }



    public function messages(): array
    {
        return [
            'uuid.unique'  => __('messages.common.uuid'),
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $fyStart = session('financial_year_start');
            $fyEnd   = session('financial_year_end');
            if ($this->order_date < $fyStart || $this->order_date > $fyEnd) {
                $validator->errors()->add('order_date', 'Order date must be within financial year.');
            }
        });
    }
}
