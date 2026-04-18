<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password123', 'email_verified_at' => now()]
        );
        $admin->assignRole('admin');

        $vendor = User::firstOrCreate(
            ['email' => 'vendor@example.com'],
            ['name' => 'Vendor', 'password' => 'password123', 'email_verified_at' => now()]
        );
        $vendor->assignRole('vendor');

        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Customer', 'password' => 'password123', 'email_verified_at' => now()]
        );
        $customer->assignRole('customer');

        $customer->addresses()->firstOrCreate(
            ['line1' => '123 Main St'],
            [
                'label' => 'Home', 'full_name' => 'Customer Demo', 'phone' => '+10000000',
                'city' => 'Los Angeles', 'state' => 'CA', 'postal_code' => '90001',
                'country' => 'USA', 'is_default' => true,
            ]
        );
    }
}
