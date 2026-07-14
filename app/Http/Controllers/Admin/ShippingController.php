<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShippingRequest;
use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
   
    public function index(){
        $shippings = Shipping::latest()->paginate(10); 
        return view('admin.shippings.index', compact('shippings'));

    }

    public function store(ShippingRequest $request){
        $shipping = Shipping::create($request->validated());
        return response()->json([
            'status' => 200,
            'message' => 'Shipping method created successfully.'
        ]);
    }


    public function update(ShippingRequest $request, Shipping $shipping){
        $shipping->update($request->validated());
        return redirect()->route('admin.shipping.index')->with('message', 'Shipping method updated successfully.');
    }

  
    public function destroy(Shipping $shipping){
        $shipping->delete();
        return redirect()->route('admin.shipping.index')->with('message', 'Shipping method deleted successfully.');
     }

  
}