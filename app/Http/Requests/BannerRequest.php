<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BannerRequest extends FormRequest
{
    
   public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        $rules = [
            'banner_title' => 'required|string|max:255',
            'banner_sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'banner_link' => 'nullable|url',
            'banner_text' => 'nullable|string|max:255',
            'order_level' => 'required|integer|min:0',
            'status' => 'nullable|boolean', 
        ];

        if ($this->isMethod('post')) {
            $rules['image'] = 'required|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        } elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['image'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'banner_title.required' => 'The banner title is required.',
            'banner_title.max' => 'The banner title cannot exceed 255 characters.',
            'banner_link.url' => 'The banner link must be a valid URL.',
            'order_level.min' => 'The order level must be a non-negative integer.',
            'image.required' => 'An image is required for new banners.',
            'image.mimes' => 'The image must be a valid JPEG, PNG, JPG, GIF, or WebP file.',
            'image.max' => 'The image size cannot exceed 2MB.',
        ];
    }
}