<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Administrator', 'vendor' => 'Vendor', 'customer' => 'Customer'] as $name => $label) {
            Role::firstOrCreate(['name' => $name], ['label' => $label]);
        }
    }
}
