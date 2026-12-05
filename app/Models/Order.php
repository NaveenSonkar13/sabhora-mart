<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address',
        'city',
        'state',
        'pincode',
        'landmark',
        'subtotal',
        'shipping',
        'total',
        'payment_method',
        'payment_status',
        'order_status',

        // Razorpay fields
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}