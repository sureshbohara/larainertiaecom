<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Banner extends Model
{
    use HasFactory;

    protected $table = 'banners';

    protected $fillable = [
        'banner_title', 'banner_sub_title', 'description', 'image', 'banner_link', 'banner_text', 'order_level', 'status'
    ];

    protected $casts = [
        'status' => 'boolean',
        'order_level' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset('default/noimage.png');
    }

    public function toggleStatus(): bool
    {
        $this->status = !$this->status;
        return $this->save();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order_level', 'asc');
    }

    public static function getRecords(int $perPage = null): \Illuminate\Pagination\LengthAwarePaginator
    {
        return self::select('id', 'banner_title', 'image', 'order_level', 'status')
            ->ordered()
            ->paginate($perPage ?? config('app.pagination.per_page', 15));
    }
    
}