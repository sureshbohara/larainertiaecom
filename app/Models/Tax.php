<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{

    protected $fillable = [
        'name',
        'description',
        'rate',
        'region',
        'status',
    ];
    protected $casts = [
        'status' => 'boolean',
        'rate' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

      public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
        return $this->status;
    }
    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function products(){
        return $this->hasMany(Product::class);
    }

}