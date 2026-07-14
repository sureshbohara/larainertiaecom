<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FaqsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules()
    {
        return [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'display_on' => 'required|in:Home,Faqs',
            'status' => 'required|in:0,1',
            'order_level' => 'nullable|integer|min:0',
        ];
    }
}