<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'slug', 'description', 'price', 'stock', 'image', 'is_ready_now', 'is_pre_order', 'pre_order_days', 'is_active'];
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
