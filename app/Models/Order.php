<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'transaction_id',
        'order_number',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'discount_amount',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
        'notes',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function orderDetails(){
        return $this->hasMany(OrderDetail::class);
    }

    public function getStatusBadgeClassAttribute(){
        return match($this->status) {
            'pending'    => 'bg-warning text-dark',
            'processing' => 'bg-info text-white',
            'shipped'    => 'bg-primary text-white',
            'delivered'  => 'bg-success text-white',
            'cancelled'  => 'bg-danger text-white',
            default      => 'bg-secondary text-white',
        };
    }

    public function getPaymentBadgeClassAttribute(){
        return match($this->payment_status) {
            'paid'    => 'bg-success',
            'pending' => 'bg-warning text-dark',
            'failed'  => 'bg-danger',
            default   => 'bg-secondary',
        };
    }
}