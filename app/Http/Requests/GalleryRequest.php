<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'display_on' => ['required', 'string', 'max:255'],
            'alt' => ['nullable', 'string', 'max:255', 'required_with:image'],
            'order_level' => ['required', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
        ];

        $rules['image'] = [
            $this->isMethod('post') ? 'required' : 'nullable',
            'image',
            'mimes:jpeg,png,jpg,gif',
            'max:2048',
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The gallery name is required.',
            'display_on.required' => 'Please select where to display the gallery.',
            'order_level.required' => 'The order level is required.',
            'image.required' => 'An image is required for new galleries.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, or GIF.',
            'image.max' => 'The image size must not exceed 2MB.',
            'alt.required_with' => 'The alt text is required when an image is uploaded.',
        ];
    }
}