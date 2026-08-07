<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code_customer_h' => ['required', 'string', 'max:20', 'unique:customer_h,code_customer_h'],
            'company' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'email' => ['nullable', 'string', 'email'],
            'terms' => ['nullable', 'integer'],
            'active' => ['nullable', 'in:Y,N'],
        ];
    }
}
