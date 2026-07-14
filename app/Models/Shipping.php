<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    
    protected $fillable = [
        'name',
        'description',
        'price',
        'region',
        'status',
    ];

 
    protected $casts = [
        'status' => 'boolean',
        'price' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

      public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
        return $this->status;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}