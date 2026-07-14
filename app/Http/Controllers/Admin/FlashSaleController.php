<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\FlashSaleService;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    protected $flashSaleService;

    public function __construct(FlashSaleService $flashSaleService){
        $this->flashSaleService = $flashSaleService;
    }

    public function flashSales(){
        $data['getData'] = $this->flashSaleService->getActiveFlashSales();
        $data['setting'] = \App\Models\Setting::find(1) ?? new \App\Models\Setting();
        $data['products'] = Product::where('status', 1)->get();
        return view('admin.flash_sales.index', $data);
    }

    public function flashSalesAdd(Request $request){
        $request->validate([
            'product_id' => 'required|integer|exists:products,id|unique:flash_sales,product_id',
            'flash_sale_price' => 'required|numeric|min:0',
        ]);

        try {
            $this->flashSaleService->addFlashSale($request->all());
            return response()->json(['status' => 200, 'msg' => 'Flash sale added successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 400, 'msg' => $e->getMessage()], 400);
        }
    }

    public function flashSalesPriceUpdate(Request $request){
        $request->validate([
            'id' => 'required|integer|exists:flash_sales,id',
            'flash_sale_price' => 'required|numeric|min:0',
        ]);

        try {
            $this->flashSaleService->updateFlashSalePrice($request->id, $request->flash_sale_price);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'msg' => $e->getMessage()], 400);
        }
    }

    public function flashSalesDelete($id){
        try {
            $this->flashSaleService->deleteFlashSale($id);
            return redirect()->route('admin.flash.sales')->with('success', 'Flash sale deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.flash.sales')->with('error', $e->getMessage());
        }
    }

 

   
}