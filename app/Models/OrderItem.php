<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
        'total_price',
    ];

    // Define relationships or other custom methods

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
