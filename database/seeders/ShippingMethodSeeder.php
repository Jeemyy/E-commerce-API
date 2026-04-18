<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        ShippingMethod::firstOrCreate(['code' => 'standard'], [
            'name' => 'Standard', 'cost' => 5.00, 'free_above' => 100, 'estimated_days' => 5, 'is_active' => true,
        ]);
        ShippingMethod::firstOrCreate(['code' => 'express'], [
            'name' => 'Express', 'cost' => 14.99, 'estimated_days' => 2, 'is_active' => true,
        ]);
    }
}
