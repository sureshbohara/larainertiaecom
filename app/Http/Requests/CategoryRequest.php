<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'parent_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255|unique:categories,name,' . ($this->category ? $this->category->id : null),
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . ($this->category ? $this->category->id : null),
            'excerpt' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg',
            'font_icon' => 'nullable|string|max:255',
            'order_level' => 'nullable|integer|min:0',
            'display_on' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'status' => 'boolean',
            'category_type' => 'required|string|in:product,service,default,blogs',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required.',
            'name.unique' => 'This category name is already taken.',
            'slug.unique' => 'This slug is already in use.',
            'image.image' => 'The file must be an image (jpeg, png, jpg).',
            'image.max' => 'The image size must not exceed 2MB.',
            'category_type.in' => 'The category type must be one of: product, service, default, blogs.',
        ];
    }
}