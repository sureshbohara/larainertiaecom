<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailsResource extends JsonResource
{
    public function toArray($request)
    {
        // Get all active promotions with their free products
        $activePromotions = $this->promotionRules()
            ->active()
            ->with('freeProduct')
            ->get();

        $freeProducts = $activePromotions->map(function ($promotion) {
            return [
                'buy_qty' => $promotion->buy_qty,
                'free_qty' => $promotion->free_qty,
                'free_product' => $promotion->freeProduct 
                    ? new ProductResource($promotion->freeProduct)
                    : null,
            ];
        })->filter(fn($item) => $item['free_product'] !== null); 

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'gallery' => $this->gallery_url,
            'sales_price' => (float) $this->sales_price,
            'previous_price' => (float) $this->previous_price,
            'flash_sale_price' => $this->flashSale && $this->flashSale->isActive()
                ? (float) $this->flashSale->flash_sale_price
                : null,
            'stock' => (int) $this->stock,
            'type' => $this->type,
            'status' => (bool) $this->status,
            'sku' => $this->sku,
            'view_count' => (int) $this->view_count,
            'faqs' => $this->faqs ?? [],
            'specifications' => $this->specifications ?? [],
            'video_link' => $this->video_link ?? null,

            'meta_keywords'      => $this->meta_keywords,
            'meta_description'      => $this->meta_description,

            'brand' => $this->brand ? [
                'id' => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ] : null,

            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
                'parent_id' => $this->category->parent_id,
            ] : null,

            'variants' => $this->variants->map(function ($variant) {
                return [
                    'id' => $variant->id,
                    'sku' => $variant->sku,
                    'price' => (float) $variant->price,
                    'stock' => (int) $variant->stock,
                    'is_default' => (bool) $variant->is_default,
                    'attributes' => $variant->options->map(function ($option) {
                        return [
                            'attribute_id' => $option->pivot->attribute_id,
                            'option_id' => $option->id,
                            'name' => $option->name,
                            'slug' => $option->slug,
                            'attribute_name' => $option->attribute->name ?? null,
                        ];
                    }),
                ];
            }),

            'flash_sale' => $this->flashSale ? [
                'flash_sale_price' => (float) $this->flashSale->flash_sale_price,
                'is_active' => $this->flashSale->isActive(),
            ] : null,

            'active_promotions' => $freeProducts->values(), // reset keys
        ];
    }
}
