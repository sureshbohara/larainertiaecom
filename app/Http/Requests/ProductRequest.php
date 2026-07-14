<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
         $product = $this->route('product');
         $productId = is_object($product) ? $product->id : $product;


        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'excerpt' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'tax_id' => ['nullable', 'exists:taxes,id'],
            'admin_id' => ['nullable', 'exists:admins,id'],
            'slug' => ['nullable', 'string', 'max:255', "unique:products,slug,{$productId}"],
            'sku' => ['nullable', 'string', 'max:100', "unique:products,sku,{$productId}"],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:2048'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['required_with:faqs.*.answer', 'string'],
            'faqs.*.answer' => ['required_with:faqs.*.question', 'string'],

            'specifications' => ['nullable', 'array'],
            'specifications.*.label' => ['required_with:specifications.*.value', 'string'],
            'specifications.*.value' => ['required_with:specifications.*.label', 'string'],

            
            'video_link' => ['nullable', 'url'],
            'previous_price' => ['nullable', 'numeric', 'min:0'],
            'sales_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'view_count' => ['nullable', 'integer', 'min:0'],


            'type' => ['nullable', Rule::in(['Travel Size', 'Eau De Parfum', 'Eau De Toilette', 'Deodorant', 'Pure Perfume'])],
            'gender' => ['nullable', Rule::in(['Women', 'Men', 'Unisex'])],

            'is_section' => ['nullable', Rule::in(['Best Selling', 'New Arrivals', 'Default'])],

    
            'status' => ['nullable','boolean'],
            'meta_keywords' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
        ];

        $imageRule = ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'];

        $rules['image'] = $this->isMethod('post')
            ? array_merge(['required'], $imageRule)
            : array_merge(['nullable'], $imageRule);

        return $rules;
    }
}
