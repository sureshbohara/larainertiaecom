<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{

    protected $fillable = ['product_id', 'flash_sale_price'];
    protected $casts = [
        'status' => 'boolean',
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }


     public function isActive(){
        $setting = Setting::find(1);
        return $setting 
            && $setting->is_flash 
            && now()->startOfDay()->between(
                $setting->flash_sales_start_date,
                $setting->flash_sales_end_date
            )
            && $this->product 
            && $this->product->stock > 0 
            && $this->product->status == 1;
    }
    

}
