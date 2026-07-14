<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';
    
    protected $fillable = [
        'name', 'email', 'address', 'rating', 'image', 'review', 'content', 'display_on', 'order_level', 'status'
    ];

    protected $casts = [
        'status' => 'boolean',
        'rating' => 'integer',
        'order_level' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }

    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
    }

    public function scopeActive($query){
        return $query->where('status', 1);
    }

    public function scopeOrdered($query){
        return $query->orderBy('order_level', 'asc');
    }

    public static function getRecords(){
        return self::ordered()->paginate(15);
    }

    public static function getAvgRating(){
        return self::where('status', 1)->avg('rating');
    }

  public static function getTotalReview(){
    return self::count();
  }
  
   
  public static function getTotalReviewLastWeek(){
     return self::where('created_at', '>=', now()->subWeek())->count();
  }


  public static function getTotalActiveReview(){
    return self::active()->count();
  }
  

}
