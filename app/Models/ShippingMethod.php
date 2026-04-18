<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = ['name','code','cost','free_above','estimated_days','is_active'];
    protected $casts = ['cost' => 'decimal:2', 'free_above' => 'decimal:2', 'is_active' => 'boolean'];

    public function calculateCost(float $subtotal): float
    {
        if ($this->free_above && $subtotal >= (float) $this->free_above) return 0.0;
        return (float) $this->cost;
    }
}
