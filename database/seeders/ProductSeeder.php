<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendor = User::where('email', 'vendor@example.com')->first();
        $cats   = Category::whereNotNull('parent_id')->get();

        $samples = [
            ['Wireless Headphones', 99.99, 50],
            ['Smartphone Pro X',    799.00, 25],
            ['Gaming Laptop 15"',  1299.00, 10],
            ['Cotton T-Shirt',       19.99, 200],
            ['Running Shoes',        89.50, 75],
            ['Coffee Maker',         59.00, 40],
            ['Office Chair',        199.00, 30],
            ['Bluetooth Speaker',    45.00, 120],
        ];

        foreach ($samples as $i => [$name, $price, $stock]) {
            $cat = $cats->random();
            $p = Product::firstOrCreate(
                ['sku' => 'SKU-' . strtoupper(Str::random(6)) . '-' . $i],
                [
                    'category_id'       => $cat->id,
                    'vendor_id'         => $vendor?->id,
                    'name'              => $name,
                    'slug'              => Str::slug($name) . '-' . $i,
                    'short_description' => "Quality $name.",
                    'description'       => "Detailed description for $name.",
                    'price'             => $price,
                    'compare_price'     => $price * 1.2,
                    'stock'             => $stock,
                    'rating'            => rand(35, 50) / 10,
                    'reviews_count'     => rand(5, 250),
                    'is_active'         => true,
                    'is_featured'       => $i < 3,
                ],
            );
            $p->images()->firstOrCreate(
                ['url' => "https://picsum.photos/seed/p$i/600/600"],
                ['alt' => $name, 'position' => 0],
            );
        }
    }
}
