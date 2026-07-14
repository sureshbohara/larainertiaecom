<?php

namespace App\Models;
use App\Traits\Slugable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory,Slugable;

    protected $fillable = [
        'name',
        'slug',
        'excerpt',
        'image',
        'font_icon',
        'order_level',
        'display_on',
        'meta_keywords',
        'meta_description',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'order_level' => 'integer',
    ];

    public function creator(){
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater(){
        return $this->belongsTo(Admin::class, 'updated_by');
    }

  
 
    public function getImageUrlAttribute(){
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }

    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
    }


    public function scopeActive($query){
        return $query->where('status', true);
    }


    public function scopeOrdered($query){
        return $query->orderBy('order_level', 'asc');
    }


    public function scopeDisplayedOn($query, $location){
        return $query->where('display_on', $location);
    }

 
    public static function getRecords(){
        $query = self::query();

        if (!is_null(request('status')) && request('status') !== '') {
            $query->where('status', request('status'));
        }
        if (!empty($filters['display_on'])) {
            $query->where('display_on', $filters['display_on']);
        }

          if (request()->filled('name')) {
            $query->where('name', 'LIKE', '%' . request('name') . '%');
        }

       return $query->ordered()->paginate(15);
    }


    public function products(){
        return $this->hasMany(Product::class);
    }


    public static function getTotalBrand(){
        return self::count();
    }

  
    public static function getTotalBrandLastWeek(){
        return self::where('created_at', '>=', now()->subWeek())->count();
    }




}