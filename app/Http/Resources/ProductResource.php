<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request){
        $activePromotions = $this->promotionRules()
        ->active()
        ->with('freeProduct')
        ->get(); 

        $freeProducts = $activePromotions->map(function($promotion) {
            return [
                'buy_qty' => $promotion->buy_qty,
                'free_qty' => $promotion->free_qty,
                'free_product' => $promotion->freeProduct 
                ? new ProductResource($promotion->freeProduct)
                : null,
            ];
    })->filter(fn($item) => $item['free_product'] !== null); 

        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'slug'           => $this->slug,
            'previous_price' => $this->previous_price,
            'sales_price'    => $this->sales_price,
            'category_id'    => $this->category_id,
            'flash_sale_price' => $this->flashSale && $this->flashSale->isActive()
            ? $this->flashSale->flash_sale_price
            : null,
            'image_url' => $this->image_url,
            'created_at'     => $this->created_at->format('Y-m-d H:i:s'),
           'active_promotions' => $freeProducts, 
           'meta_keywords'      => $this->meta_keywords,
           'meta_description'      => $this->meta_description,
    ];
}

}
