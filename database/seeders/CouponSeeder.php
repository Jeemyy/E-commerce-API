<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::firstOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percent', 'value' => 10, 'min_subtotal' => 0,
            'usage_limit_per_user' => 1, 'is_active' => true,
            'expires_at' => now()->addMonths(6),
        ]);
        Coupon::firstOrCreate(['code' => 'SAVE20'], [
            'type' => 'fixed', 'value' => 20, 'min_subtotal' => 100,
            'usage_limit_per_user' => 3, 'is_active' => true,
            'expires_at' => now()->addMonths(3),
        ]);
    }
}
