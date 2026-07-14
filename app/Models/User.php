<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'provider',
        'provider_id',
        'address',
        'phone',
        'image',
        'gender',
        'details',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(){
        return $this->image ? asset('storage/' . $this->image) : asset('default/noimage.png');
    }

    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
        return $this->status;
    }

    public static function getTotalCustomer(){
        return self::count();
    }

    public static function getTotalCustomersLastWeek(){
        return self::where('created_at', '>=', now()->subWeek())->count();
    }

    public function orders(){
        return $this->hasMany(Order::class);
    }
}