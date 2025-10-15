<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('user.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->route('user');
        
        return [
           'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')

                    ->ignore($user->uuid, 'uuid'),
            ],
            // 'uuid' => 'required',

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],

            'username' => [
                'required',
                'string',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

             'phone_number' => ['nullable', 'string', 'max:20'],
        ];
    }
}
