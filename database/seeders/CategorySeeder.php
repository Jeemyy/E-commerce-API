<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Electronics' => ['Phones', 'Laptops', 'Accessories'],
            'Fashion'     => ['Men', 'Women', 'Kids'],
            'Home'        => ['Kitchen', 'Furniture'],
        ];

        foreach ($tree as $parentName => $children) {
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($parentName)],
                ['name' => $parentName, 'is_active' => true],
            );
            foreach ($children as $child) {
                Category::firstOrCreate(
                    ['slug' => Str::slug("$parentName-$child")],
                    ['name' => $child, 'parent_id' => $parent->id, 'is_active' => true],
                );
            }
        }
    }
}
