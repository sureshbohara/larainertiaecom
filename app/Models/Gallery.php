<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'display_on', 'image', 'alt', 'order_level', 'status'];

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }

    public function toggleStatus(): void{
        $this->update(['status' => !$this->status]);
    }

    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function scopeOrdered($query){
        return $query->orderBy('order_level', 'asc');
    }

     public static function getRecords(){
        $query = Gallery::query();
         if (!empty(request('display_on'))) {
            $query->where('display_on', 'LIKE', '%' . request('display_on') . '%');
        }

        if (!is_null(request('status')) && request('status') !== '') {
         $status = request('status');
        $query->where('status', '=', $status);
        }

        if (request()->filled('name')) {
          $query->where('name', 'LIKE', '%' . request('name') . '%');
        }

       return $query->ordered()->paginate(15);
       }
   

    public static function getTotalGallery(): int{
        return self::count();
    }

    public static function getTotalGalleryLastWeek(): int{
        return self::where('created_at', '>=', now()->subWeek())->count();
    }
}