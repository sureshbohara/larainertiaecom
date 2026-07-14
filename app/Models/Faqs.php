<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Faqs extends Model
{
    use HasFactory;

    protected $table = 'faqs';

    protected $fillable = ['question', 'answer', 'status', 'display_on', 'order_level'];

    protected $casts = [
        'status' => 'boolean',
        'order_level' => 'integer',
    ];

    public static function getTotalFaqs(){
        return self::count();
    }

    public static function getTotalFaqsLastWeek(){
        $startOfWeek = Carbon::now()->subWeek()->startOfWeek();
        $endOfWeek = Carbon::now()->subWeek()->endOfWeek();
        return self::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
    }


    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
        return $this->status;
    }

    public function scopeActive($query){
        return $query->where('status', 1);
    }


    public function scopeOrdered($query){
        return $query->orderBy('order_level', 'asc');
    }

 
    public static function getRecords(){
        $query = self::query();
        if (!empty(request('display_on'))) {
            $query->where('display_on', 'LIKE', '%' . request('display_on') . '%');
        }

        if (!is_null(request('status')) && request('status') !== '') {
            $query->where('status', '=', request('status'));
        }

        if (request()->filled('question')) {
            $query->where('question', 'LIKE', '%' . request('question') . '%');
        }

        return $query->ordered()->paginate(15);
    }

    public function scopeDisplayOn($query, $value){
        return $query->where('display_on', $value);
    }
}