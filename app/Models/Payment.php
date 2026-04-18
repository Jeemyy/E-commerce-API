<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['order_id','gateway','transaction_id','status','amount','currency','payload'];
    protected $casts = [
        'status'  => PaymentStatus::class,
        'amount'  => 'decimal:2',
        'payload' => 'array',
    ];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
}
