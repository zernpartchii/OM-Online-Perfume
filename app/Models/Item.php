<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'item',
        'description',
        'image',
        'qty',
        'price',
    ];

    // Additional methods or relationships can be added here

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')->withPivot('quantity', 'price');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'item_id');
    }

    public function customerOrders()
    {
        return $this->hasMany(CustomerOrder::class, 'item_id');
    }
}
