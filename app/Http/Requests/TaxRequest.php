<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaxRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return auth()->check();
    }

 
    public function rules(): array
    {
        $taxId = $this->route('tax') ? $this->route('tax')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('taxes', 'name')->ignore($taxId),
            ],
            'description' => ['nullable', 'string'],
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'region' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
        ];
    }

   
    public function messages(): array
    {
        return [
            'name.required' => 'The tax name is required.',
            'name.unique' => 'This tax name is already in use.',
            'rate.min' => 'The tax rate must be a non-negative number.',
            'rate.max' => 'The tax rate cannot exceed 100%.',
        ];
    }
}