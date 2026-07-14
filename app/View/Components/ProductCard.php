<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Product;

class ProductCard extends Component
{
    public $product;
    public $isOutOfStock;
    public $hasDiscount;
    public $discountPercentage;
    public $defaultVariantId;

    public function __construct(Product $product){
        $this->product = $product;
        $this->isOutOfStock = isset($product->stock) && $product->stock <= 0;
        $this->hasDiscount = $product->previous_price 
            && $product->previous_price > $product->sales_price;
        $this->discountPercentage = $this->hasDiscount
            ? round((($product->previous_price - $product->sales_price) / $product->previous_price) * 100)
            : 0;
        
        $this->defaultVariantId = $product->variants
            ->where('is_default', true)
            ->first()?->id 
            ?? $product->variants->first()?->id;
    }

    public function render(){
        return view('components.product-card');
    }
}