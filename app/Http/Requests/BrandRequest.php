<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:brands,name,' . ($this->brand ? $this->brand->id : null),
            'slug' => 'nullable|string|max:255|unique:brands,slug,' . ($this->brand ? $this->brand->id : null),
            'excerpt' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
            'font_icon' => 'nullable|string|max:255',
            'order_level' => 'nullable|integer|min:0',
            'display_on' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'status' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The brand name is required.',
            'name.unique' => 'This brand name is already taken.',
            'slug.unique' => 'This slug is already in use.',
            'image.image' => 'The file must be an image (jpeg, png, jpg).',
            'image.max' => 'The image size must not exceed 2MB.',
        ];
    }
}