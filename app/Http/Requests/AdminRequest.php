<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $adminId = $this->route('admin')?->id ?? $this->route('users')?->id ?? null;


        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email'],
            'password' => ['nullable', 'string', 'min:8'],
            'role_id' => 'required|exists:roles,id',
            'address' => 'required|string|max:500',
            'mobile' => ['required', 'string', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'max:15'],
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gender' => 'required|in:male,female,other',
            'details' => 'nullable|string|max:1000',
            'status' => 'boolean',
            'order_level' => 'nullable|integer|min:0',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('password') === false) {
            $this->merge([
                'password' => null,
            ]);
        }
    }
}