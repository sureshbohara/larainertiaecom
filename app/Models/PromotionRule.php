<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PromotionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'free_product_id',
        'buy_qty',
        'free_qty',
        'start_date',
        'end_date',
        'active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'active' => 'boolean',
    ];

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function freeProduct(){
        return $this->belongsTo(Product::class, 'free_product_id');
    }

    public function scopeActive($query){
        return $query->where('active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            });
    }
}
