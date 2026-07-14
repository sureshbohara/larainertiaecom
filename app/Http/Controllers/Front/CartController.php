<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CartController extends Controller
{
    public function applyCoupon(Request $request){
        $request->validate([
            'coupon_code' => 'required|string',
            'subtotal' => 'required|numeric|min:0'
        ]);
        
        // Find active coupon
        $coupon = Coupon::active()->where('coupon_code', $request->coupon_code)->first();
        if (!$coupon) {
            return response()->json(['error' => 'Invalid or expired coupon code.'], 422);
        }
        // Check minimum order amount
        if ($request->subtotal < $coupon->min_order_amount) {
            return response()->json([
                'error' => 'Minimum order amount for this coupon is $' . number_format($coupon->min_order_amount, 2)
            ], 422);
        }
        // Calculate discount based on type
        $discountAmount = 0;
        if ($coupon->discount_type === 'percentage') {
            $discountAmount = ($request->subtotal * $coupon->discount_price) / 100;
        } elseif ($coupon->discount_type === 'fixed') {
            $discountAmount = $coupon->discount_price;
        }
        // Ensure discount doesn't exceed subtotal
        $discountAmount = min($discountAmount, $request->subtotal);
        return response()->json([
            'success' => 'Coupon applied successfully!',
            'coupon' => [
                'code' => $coupon->coupon_code,
                'type' => $coupon->discount_type,
                'value' => $coupon->discount_price,
            ],
            'discount' => round($discountAmount, 2)
        ]);
    }
}