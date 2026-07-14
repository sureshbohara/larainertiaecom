<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FlashSaleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'product' => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'slug' => $this->product->slug,
                'sales_price' => $this->product->sales_price,
                'flash_sale_price' => $this->flash_sale_price,
                'stock' => $this->product->stock,
                'image_url' => $this->product->image_url,
            ],
            'is_active' => $this->isActive(),
        ];
    }
}
