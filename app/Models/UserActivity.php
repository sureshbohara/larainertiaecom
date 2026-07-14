<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class UserActivity extends Model
{
    use HasFactory;
    protected $table = 'user_activities';
    protected $fillable = [
        'admin_id', 
        'ip_address', 
        'device_type', 
        'browser', 
        'os', 
        'user_agent', 
        'activity'
    ];
    protected $casts = [
        'created_at' => 'datetime',
    ];
    public $timestamps = true;

   public function admin_user(){
    return $this->belongsTo(Admin::class, 'admin_id')->select(['id', 'name']);
   }

}
