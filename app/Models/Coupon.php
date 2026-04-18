<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coupon extends Model
{
    protected $fillable = [
        'code','type','value','min_subtotal',
        'usage_limit_per_user','total_usage_limit','used_count',
        'starts_at','expires_at','is_active',
    ];
    protected $casts = [
        'value' => 'decimal:2', 'min_subtotal' => 'decimal:2',
        'starts_at' => 'datetime', 'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coupon_user')
            ->withPivot('used_count')->withTimestamps();
    }

    public function isCurrentlyValid(): bool
    {
        if (! $this->is_active) return false;
        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at))   return false;
        if ($this->expires_at && $now->gt($this->expires_at)) return false;
        if ($this->total_usage_limit && $this->used_count >= $this->total_usage_limit) return false;
        return true;
    }

    public function discountFor(float $subtotal): float
    {
        if ($this->min_subtotal && $subtotal < (float) $this->min_subtotal) return 0.0;
        return $this->type === 'percent'
            ? round($subtotal * ((float) $this->value / 100), 2)
            : min((float) $this->value, $subtotal);
    }
}
