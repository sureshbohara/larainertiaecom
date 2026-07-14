<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShippingRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return auth()->check();
    }

 
    public function rules(): array
    {
        $shippingId = $this->route('shipping') ? $this->route('shipping')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shippings', 'name')->ignore($shippingId),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'region' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
        ];
    }

  
    public function messages(): array
    {
        return [
            'name.required' => 'The shipping method name is required.',
            'name.unique' => 'This shipping method name is already in use.',
            'price.min' => 'The price must be a non-negative number.',
        ];
    }
}