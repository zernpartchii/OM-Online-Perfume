<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'cart';

    protected $fillable = [
        'item_id',
        'user_id',
        'qty',
    ];

    // Define relationships or additional methods if needed

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
