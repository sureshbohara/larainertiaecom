<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
   
    public function index(){
        $coupons = Coupon::latest()->paginate(10);
        return view('admin.coupons.index', compact('coupons'));
    }

     
     public function create(){
        return view('admin.coupons.form');
    }

 
    public function store(CouponRequest $request){
        $coupon = Coupon::create($request->validated());
        return response()->json(['message' => 'Coupon created successfully']);
    }
    

    public function edit(Coupon $coupon){
        return view('admin.coupons.form', compact('coupon'));
    }
   
  
    public function update(CouponRequest $request, Coupon $coupon){
        $coupon->update($request->validated());
        return response()->json(['message' => 'Coupon updated successfully']);
    }

    public function destroy(Coupon $coupon){
        $coupon->delete();
        return redirect()->route('admin.coupon.index')->with('message', 'Coupon deleted successfully.');
    }


   public function couponStatus(Request $request){
        $request->validate([
            'status_id' => ['required', 'exists:coupons,id'],
        ]);
        $coupon = Coupon::findOrFail($request->status_id);
        $coupon->toggleStatus();
        return response()->json(['status' => 200, 'message' => 'Coupon status updated successfully']);
    }


}