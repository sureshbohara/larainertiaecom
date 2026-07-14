<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttributeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $attributeId = $this->route('attribute') ? $this->route('attribute')->id : null;

        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('attributes')->ignore($attributeId),
            ],
            'type' => [
                'required',
                Rule::in(['text', 'select', 'number']),
            ],
            'order_level' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ];

        // Require terms only for 'select' type
        if ($this->input('type') === 'select') {
            $rules['terms'] = ['required', 'array', 'min:1'];
            $rules['terms.*.name'] = [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $terms = $this->input('terms', []);
                    $names = array_column($terms, 'name');
                    if (count(array_unique($names)) !== count($names)) {
                        $fail('Term names must be unique within the attribute.');
                    }
                },
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The attribute name is required.',
            'name.unique' => 'This attribute name is already taken.',
            'name.max' => 'The attribute name cannot exceed 255 characters.',
            'type.required' => 'The attribute type is required.',
            'type.in' => 'The selected attribute type is invalid.',
            'order_level.integer' => 'The order level must be a valid number.',
            'order_level.min' => 'The order level cannot be negative.',
            'terms.required' => 'At least one term is required for select attributes.',
            'terms.min' => 'At least one term is required for select attributes.',
            'terms.*.name.required' => 'Each term name is required.',
            'terms.*.name.max' => 'Each term name cannot exceed 255 characters.',
        ];
    }
}