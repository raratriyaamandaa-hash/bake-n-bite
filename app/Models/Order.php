<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_name', 'customer_phone', 'customer_email', 'order_number', 'total_price', 'pickup_date', 'pickup_time', 'status', 'payment_method', 'payment_status', 'payment_proof', 'payment_date', 'notes'];
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
