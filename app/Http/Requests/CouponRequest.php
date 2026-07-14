<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return auth()->check(); // Ensure the user is authenticated
    }

  
    public function rules(): array
    {
        $couponId = $this->route('coupon') ? $this->route('coupon')->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'coupon_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('coupons', 'coupon_code')->ignore($couponId),
            ],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'max_uses_per_user' => ['nullable', 'integer', 'min:1'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_price' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($this->input('discount_type') === 'percentage' && ($value < 0 || $value > 100)) {
                        $fail('The discount price must be between 0 and 100 for percentage type.');
                    }
                },
            ],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date', 'before_or_equal:exp_date'],
            'exp_date' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['required', 'boolean'],
        ];
    }

  
    public function messages(): array
    {
        return [
            'name.required' => 'The coupon name is required.',
            'coupon_code.unique' => 'This coupon code is already in use.',
            'discount_type.in' => 'The discount type must be either "percentage" or "fixed".',
            'exp_date.after_or_equal' => 'The expiration date must be today or a future date.',
            'start_date.before_or_equal' => 'The start date must be on or before the expiration date.',
        ];
    }
}