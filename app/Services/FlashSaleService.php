<?php 
namespace App\Services;

use App\Models\FlashSale;
use App\Models\Setting;

class FlashSaleService
{


    public function getActiveFlashSales(){
        $setting = Setting::find(1);
        if (!$setting || !$setting->is_flash || !now()->startOfDay()->between($setting->flash_sales_start_date, $setting->flash_sales_end_date)) {
            return collect([]);
        }

        return FlashSale::with('product')
            ->whereHas('product', function ($query) {
                $query->where('status', 1)->where('stock', '>', 0);
            })
            ->get()
            ->filter(fn ($flashSale) => $flashSale->isActive());
    }

    

    public function addFlashSale(array $data){
        $setting = Setting::find(1);
        if (!$setting || !$setting->is_flash) {
            throw new \Exception('Flash sale event is not active.');
        }
        return FlashSale::updateOrCreate(
            ['product_id' => $data['product_id']],
            ['flash_sale_price' => $data['flash_sale_price']]
        );
    }



    public function updateFlashSalePrice($id, $flashSalePrice){
        $flashSale = FlashSale::findOrFail($id);
        $flashSale->flash_sale_price = $flashSalePrice;
        $flashSale->save();
        return $flashSale;
    }



    public function deleteFlashSale($id){
        $flashSale = FlashSale::findOrFail($id);
        $flashSale->delete();
    }

 
 

}
