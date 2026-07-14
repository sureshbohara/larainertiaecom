<?php
namespace App\Http\Requests;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $page = $this->route('page');
        $pageId = $page instanceof Page ? $page->id : $page;

        return [
            'display_on' => ['required', 'string', Rule::in(['header', 'footer', 'both', 'default'])],
            'name' => ['required', 'string', 'max:255', Rule::unique('pages')->ignore($pageId)],
            'excerpt' => ['required', 'string', 'max:500'],
            'description' => ['sometimes', 'nullable', 'string'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,png,jpeg', 'max:2048'],
            'order_level' => ['required', 'integer', 'min:0'],
            'template' => ['sometimes', 'nullable', 'string', Rule::in(['default', 'custom', 'landing'])],
            'feature_list' => ['sometimes', 'nullable', 'array'],
            'feature_list.*' => ['string', 'max:255'],
            'faqs' => ['sometimes', 'nullable', 'array'],
            'faqs.*.label' => ['nullable', 'string', 'max:255'],
            'faqs.*.detail' => ['nullable', 'string'],
            'meta_keywords' => ['sometimes', 'nullable', 'string', 'max:255'],
            'meta_description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'status' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->boolean('status'),
        ]);
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'A page with this name already exists.',
            'image.mimes' => 'The image must be a JPG, PNG, or JPEG file.',
            'image.max' => 'The image size must not exceed 2MB.',
        ];
    }
}