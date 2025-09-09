<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
  public function authorize(): bool
  {
    return $this->user()->can('company.create');
  }

  public function rules(): array
  {
    return [
      'name' => 'required|string|max:255',
      'print_name' => 'nullable|string|max:255',
      'legal_name' => 'nullable|string|max:255',
      'country' => 'nullable|string|max:255',
      'state' => 'nullable|string|max:255',
      'address' => 'nullable|string',
      'cin' => 'nullable|string|max:21',
      'it_pan' => 'nullable|string|max:10',
      'phone_no' => 'nullable|string|max:15',
      'email' => 'nullable|email|max:255',
      'gst_number' => 'nullable|string|max:15',
      'owner_name' => 'nullable|string|max:255',
      'industry_type' => 'nullable|string|max:255',
      'currency' => 'nullable|string|max:5',

      'type_of_dealer' => 'nullable|in:regular,composition,unregistered,consumer,overseas',
      'is_active' => 'nullable|in:active,inactive',

      'bank_acc_no' => 'nullable|string|max:30',
      'bank_ifsc_code' => 'nullable|string|max:15',
      'bank_name' => 'nullable|string|max:255',
      'bank_branch' => 'nullable|string|max:255',
    ];
  }
}
