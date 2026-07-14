<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
class CheckoutController extends Controller
{

    public function checkoutPage(){
        return Inertia::render('Checkout');
    }

    public function processCheckout(Request $request){

    }

  
}