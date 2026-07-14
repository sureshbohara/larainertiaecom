<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $guard = 'admin';
    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'address', 'mobile', 'details', 'image',
        'gender', 'status', 'order_level', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $dates = ['last_login_at'];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'status' => 'boolean',
    ];


    protected static function boot(){
     parent::boot();
     static::deleting(function ($admin) {
        $admin->userActivities()->delete();
     });
    }
    
    public function userActivities(){
        return $this->hasMany(UserActivity::class, 'admin_id');
    }


    public function role(){
        return $this->belongsTo(Role::class);
    }

    public function scopeOrdered($query){
        return $query->orderBy('order_level');
    }

    public function scopeActive($query){
        return $query->where('status', true);
    }

    public function toggleStatus(){
        $this->update(['status' => !$this->status]);
    }

    public function getImageUrlAttribute(){
      return $this->image ? asset('storage/' . $this->image) : asset('default/noimage.png');
    }


    public static function getRecords(){
        $query = self::query();

        if (auth()->guard('admin')->check()) {
          $query->where('id', '!=', auth()->guard('admin')->id());
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if ($roleId = request('role_id')) {
            $query->where('role_id', $roleId);
        }

        if ($name = request('name')) {
            $query->where('name', 'LIKE', "%{$name}%");
        }

        return $query->ordered()->paginate(15);
    }


}