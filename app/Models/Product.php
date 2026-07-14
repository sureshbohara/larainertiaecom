<?php

namespace App\Models;

use App\Traits\Slugable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, Slugable;

    protected $guarded = ['id'];

    protected $casts = [
        'gallery' => 'array',
        'faqs' => 'array',
        'specifications' => 'array',
        'status' => 'boolean',
        'stock' => 'integer',
        'view_count' => 'integer',
    ];

    // Accessors
    public function getImageUrlAttribute(): string
    {
        return $this->image 
        ? asset('storage/' . $this->image) 
        : asset(config('app.default_image', 'default/noimage.png'));
    }

    public function getGalleryUrlAttribute(): array
    {
        $gallery = is_string($this->gallery) ? json_decode($this->gallery, true) : $this->gallery;
        if (empty($gallery) || (count($gallery) === 1 && empty($gallery[0]))) {
            return []; 
        }
        return array_values(
            array_map(fn($image) => asset('storage/' . $image), array_filter($gallery, fn($image) => !empty($image)))
        );
    }

    // Toggle status method
    public function toggleStatus(): bool
    {
        $this->status = !$this->status;
        $this->save();
        return $this->status;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeStockOut($query){
      return $query->where('stock', '<=', 0);
  }


    // Relationships

  public function vendor(){
    return $this->belongsTo(Admin::class, 'admin_id');
}

public function brand()
{
    return $this->belongsTo(Brand::class);
}

public function tax()
{
    return $this->belongsTo(Tax::class);
}

public function creator()
{
    return $this->belongsTo(Admin::class, 'created_by');
}

public function updater()
{
    return $this->belongsTo(Admin::class, 'updated_by');
}

public function category()
{
    return $this->belongsTo(Category::class);
}


public function variants(){
    return $this->hasMany(ProductVariant::class);
}





public function promotionRules(){
    return $this->hasMany(PromotionRule::class, 'product_id');
}

public function freeInPromotions(){
    return $this->hasMany(PromotionRule::class, 'free_product_id');
}






public static function getTotalProduct(){
    return self::count();
}


public static function getTotalProductsLastWeek(){
    return self::where('created_at', '>=', now()->subWeek())->count();
}

public function flashSale(){
    return $this->hasOne(FlashSale::class);
}

public function getCurrentPriceAttribute(){
    return $this->flashSale && $this->flashSale->isActive() ? $this->flashSale->flash_sale_price : $this->sales_price;
}






public function reviews(){
    return $this->hasMany(ProductReview::class)->where('status', true);
}

public function allReviews(){
    return $this->hasMany(ProductReview::class);
}

public function getAverageRatingAttribute(){
    return round($this->reviews()->avg('rating') ?? 0, 1);
}




}
