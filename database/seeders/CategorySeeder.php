<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and accessories',
            ],
            [
                'name' => 'Food & Beverage',
                'description' => 'Food items and beverages',
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and fashion items',
            ],
            [
                'name' => 'Books & Stationery',
                'description' => 'Books, magazines, and stationery items',
            ],
            [
                'name' => 'Home & Living',
                'description' => 'Home decor and living essentials',
            ],
            [
                'name' => 'Health & Beauty',
                'description' => 'Health and beauty products',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
