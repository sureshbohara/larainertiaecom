<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{

   
    protected $fillable = [
        'name',
        'coupon_code',
        'usage_limit',
        'max_uses_per_user',
        'discount_type',
        'discount_price',
        'min_order_amount',
        'start_date',
        'exp_date',
        'status',
    ];

   
    protected $casts = [
        'discount_type' => 'string',
        'status' => 'boolean',
        'start_date' => 'date',
        'exp_date' => 'date',
        'deleted_at' => 'datetime',
    ];

      public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
        return $this->status;
    }

   
    public function scopeActive($query)
    {
        return $query->where('status', 1)
                     ->whereDate('exp_date', '>=', now())
                     ->where(function ($query) {
                         $query->whereNull('start_date')
                               ->orWhereDate('start_date', '<=', now());
                     });
    }
}