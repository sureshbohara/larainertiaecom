<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaxRequest;
use App\Models\Tax;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    public function index(){
        $taxes = Tax::latest()->paginate(10);
        return view('admin.taxes.index', compact('taxes'));
    }

    public function store(TaxRequest $request){
        $tax = Tax::create($request->validated());
        return response()->json([
            'status' => 200,
            'message' => 'Tax method created successfully.'
        ]);
    }

    public function update(TaxRequest $request, Tax $tax){
        $tax->update($request->validated());
        return redirect()->route('admin.tax.index')->with('message', 'Tax updated successfully.');
    }

    public function destroy(Tax $tax){
        $tax->delete();
        return redirect()->route('admin.tax.index')->with('message', 'Tax method deleted successfully.');
    }
}