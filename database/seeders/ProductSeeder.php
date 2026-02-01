<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Electronics
            [
                'category_id' => 1,
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with USB receiver',
                'sku' => 'ELEC-001',
                'barcode' => '1234567890001',
                'price' => 25.99,
                'cost' => 15.00,
                'stock' => 50,
                'min_stock' => 10,
            ],
            [
                'category_id' => 1,
                'name' => 'USB-C Cable',
                'description' => 'Fast charging USB-C cable 1 meter',
                'sku' => 'ELEC-002',
                'barcode' => '1234567890002',
                'price' => 9.99,
                'cost' => 5.00,
                'stock' => 100,
                'min_stock' => 20,
            ],
            [
                'category_id' => 1,
                'name' => 'Bluetooth Headphones',
                'description' => 'Noise-cancelling wireless headphones',
                'sku' => 'ELEC-003',
                'barcode' => '1234567890003',
                'price' => 79.99,
                'cost' => 45.00,
                'stock' => 30,
                'min_stock' => 5,
            ],

            // Food & Beverage
            [
                'category_id' => 2,
                'name' => 'Mineral Water 600ml',
                'description' => 'Pure mineral water',
                'sku' => 'FOOD-001',
                'barcode' => '1234567890004',
                'price' => 1.50,
                'cost' => 0.80,
                'stock' => 200,
                'min_stock' => 50,
            ],
            [
                'category_id' => 2,
                'name' => 'Coffee Beans 250g',
                'description' => 'Premium arabica coffee beans',
                'sku' => 'FOOD-002',
                'barcode' => '1234567890005',
                'price' => 12.99,
                'cost' => 7.00,
                'stock' => 40,
                'min_stock' => 10,
            ],
            [
                'category_id' => 2,
                'name' => 'Chocolate Bar',
                'description' => 'Dark chocolate 70% cocoa',
                'sku' => 'FOOD-003',
                'barcode' => '1234567890006',
                'price' => 3.99,
                'cost' => 2.00,
                'stock' => 150,
                'min_stock' => 30,
            ],

            // Clothing
            [
                'category_id' => 3,
                'name' => 'Cotton T-Shirt',
                'description' => 'Comfortable cotton t-shirt',
                'sku' => 'CLTH-001',
                'barcode' => '1234567890007',
                'price' => 19.99,
                'cost' => 10.00,
                'stock' => 60,
                'min_stock' => 15,
            ],
            [
                'category_id' => 3,
                'name' => 'Denim Jeans',
                'description' => 'Classic blue denim jeans',
                'sku' => 'CLTH-002',
                'barcode' => '1234567890008',
                'price' => 49.99,
                'cost' => 25.00,
                'stock' => 40,
                'min_stock' => 10,
            ],

            // Books & Stationery
            [
                'category_id' => 4,
                'name' => 'Notebook A5',
                'description' => 'Ruled notebook 100 pages',
                'sku' => 'BOOK-001',
                'barcode' => '1234567890009',
                'price' => 4.99,
                'cost' => 2.50,
                'stock' => 80,
                'min_stock' => 20,
            ],
            [
                'category_id' => 4,
                'name' => 'Ballpoint Pen Set',
                'description' => 'Set of 10 blue ballpoint pens',
                'sku' => 'BOOK-002',
                'barcode' => '1234567890010',
                'price' => 7.99,
                'cost' => 4.00,
                'stock' => 100,
                'min_stock' => 25,
            ],

            // Home & Living
            [
                'category_id' => 5,
                'name' => 'Ceramic Mug',
                'description' => 'White ceramic coffee mug 350ml',
                'sku' => 'HOME-001',
                'barcode' => '1234567890011',
                'price' => 8.99,
                'cost' => 4.50,
                'stock' => 70,
                'min_stock' => 15,
            ],
            [
                'category_id' => 5,
                'name' => 'LED Desk Lamp',
                'description' => 'Adjustable LED desk lamp',
                'sku' => 'HOME-002',
                'barcode' => '1234567890012',
                'price' => 29.99,
                'cost' => 15.00,
                'stock' => 35,
                'min_stock' => 8,
            ],

            // Health & Beauty
            [
                'category_id' => 6,
                'name' => 'Hand Sanitizer 100ml',
                'description' => 'Antibacterial hand sanitizer',
                'sku' => 'HLTH-001',
                'barcode' => '1234567890013',
                'price' => 5.99,
                'cost' => 3.00,
                'stock' => 120,
                'min_stock' => 30,
            ],
            [
                'category_id' => 6,
                'name' => 'Face Mask Pack',
                'description' => 'Disposable face masks pack of 50',
                'sku' => 'HLTH-002',
                'barcode' => '1234567890014',
                'price' => 14.99,
                'cost' => 8.00,
                'stock' => 90,
                'min_stock' => 20,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
