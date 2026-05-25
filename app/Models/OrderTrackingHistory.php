<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTrackingHistory extends Model
{
    protected $primaryKey = 'Order_Tracking_History_ID';

    protected $fillable = [
        'Order_ID',
        'User_ID',
        'status',
        'title',
        'message',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'Order_ID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'User_ID');
    }
}
