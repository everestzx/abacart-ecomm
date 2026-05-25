<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'Order_ID';

    protected $casts = [
        'shipped_at' => 'datetime',
        'estimated_delivery_date' => 'date',
        'payment_confirmed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'User_ID');
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'Coupon_ID');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'Order_ID');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'Address_ID');
    }

    public function trackingHistories()
    {
        return $this->hasMany(OrderTrackingHistory::class, 'Order_ID');
    }

    public function paymentConfirmedBy()
    {
        return $this->belongsTo(User::class, 'payment_confirmed_by');
    }

    public function notifications()
    {
        return $this->hasMany(UserNotification::class, 'Order_ID');
    }
}
