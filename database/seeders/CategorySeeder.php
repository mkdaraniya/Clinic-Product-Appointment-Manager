<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronics' => [
                'Mobiles',
                'Laptops',
                'Cameras',
            ],
            'Fashion' => [
                'Men Clothing',
                'Women Clothing',
                'Accessories',
            ],
            'Home Appliances' => [
                'Kitchen',
                'Furniture',
                'Decor',
            ],
        ];

        foreach ($categories as $parentName => $childList) {

            // Create Parent
            $parent = Category::create([
                'name' => $parentName,
                'parent_id' => null,
            ]);

            // Create Children
            foreach ($childList as $childName) {
                Category::create([
                    'name' => $childName,
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
