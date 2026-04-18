<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number','user_id','address_id','shipping_method_id','coupon_id',
        'status','subtotal','discount','shipping_cost','tax','total',
        'shipping_address_snapshot','notes','placed_at','shipped_at','delivered_at','cancelled_at',
    ];
    protected $casts = [
        'status' => OrderStatus::class,
        'shipping_address_snapshot' => 'array',
        'placed_at'    => 'datetime',
        'shipped_at'   => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'subtotal' => 'decimal:2', 'discount' => 'decimal:2',
        'shipping_cost' => 'decimal:2', 'tax' => 'decimal:2', 'total' => 'decimal:2',
    ];

    public function user(): BelongsTo            { return $this->belongsTo(User::class); }
    public function address(): BelongsTo         { return $this->belongsTo(Address::class); }
    public function shippingMethod(): BelongsTo  { return $this->belongsTo(ShippingMethod::class); }
    public function coupon(): BelongsTo          { return $this->belongsTo(Coupon::class); }
    public function items(): HasMany             { return $this->hasMany(OrderItem::class); }
    public function payment(): HasOne            { return $this->hasOne(Payment::class); }
}
