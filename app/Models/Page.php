<?php
namespace App\Models;
use App\Traits\Slugable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{

    use HasFactory,Slugable;

    protected $fillable = [
        'display_on',
        'name',
        'slug',
        'excerpt',
        'description',
        'image',
        'order_level',
        'template',
        'feature_list',
        'faqs',
        'meta_keywords',
        'meta_description',
        'status'
    ];

    protected $casts = [
        'feature_list' => 'array',
        'faqs' => 'array',
        'status' => 'boolean'
    ];

    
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

    public function scopeDisplayOn($query, $value){
        return $query->where('display_on', $value);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }

    public static function getRecords(){
        $query = self::query();

        if (request()->has('status') && request('status') !== '') {
            $query->where('status', request('status'));
        }

        if ($displayOn = request('display_on')) {
            $query->where('display_on', $displayOn);
        }

        if ($name = request('name')) {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        return $query->select('id', 'name', 'slug', 'order_level', 'status', 'image', 'template','display_on')
        ->ordered()
        ->paginate(15);
    }
    
}