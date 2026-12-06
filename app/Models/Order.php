<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'province',
        'postal_code',
        'delivery_notes',
        'total_items',
        'subtotal',
        'shipping_fee',
        'total_price',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /** Statuses in the order they happen; used for the tracking timeline. */
    public const STATUS_FLOW = ['pending', 'processed', 'shipped', 'delivered', 'completed'];

    /**
     * Get the user associated with the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items associated with the order.
     */
    public function items()
    {
        return $this->belongsToMany(Item::class, 'order_items')
            ->withPivot('quantity', 'price');
    }

    public function customerOrders()
    {
        return $this->hasMany(CustomerOrder::class, 'order_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function orderItems()
    {
        return $this->hasMany(Item::class);
    }

    public function getNumberAttribute(): string
    {
        return 'OM-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    /** Normalises the legacy "process" spelling to the admin's "processed". */
    public function getNormalizedStatusAttribute(): string
    {
        return $this->status === 'process' ? 'processed' : (string) $this->status;
    }

    public function getStatusLabelAttribute(): string
    {
        return config('shop.order_statuses.' . $this->normalized_status, ucfirst((string) $this->status));
    }

    public function getStatusStepAttribute(): int
    {
        $index = array_search($this->normalized_status, self::STATUS_FLOW, true);

        return $index === false ? 0 : $index;
    }

    /** The status the admin can move this order to next, or null once completed. */
    public function getNextStatusAttribute(): ?string
    {
        $index = array_search($this->normalized_status, self::STATUS_FLOW, true);

        return $index === false ? null : (self::STATUS_FLOW[$index + 1] ?? null);
    }

    public function getCanCancelAttribute(): bool
    {
        return $this->normalized_status === 'pending';
    }

    public function getPaymentLabelAttribute(): string
    {
        return config('shop.payment_methods.' . $this->payment_method . '.label', (string) $this->payment_method);
    }
}
