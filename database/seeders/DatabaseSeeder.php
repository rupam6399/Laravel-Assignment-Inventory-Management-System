<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Create Categories
        $categories = [
            'Electronics',
            'Clothing',
            'Home & Kitchen',
            'Books',
            'Sports & Outdoors',
        ];

        $categoryModels = [];
        foreach ($categories as $catName) {
            $categoryModels[] = Category::create(['name' => $catName]);
        }

        // 3. Create Sample Products
        $sampleProducts = [
            [
                'name' => 'Ultrabook Laptop',
                'sku' => 'LAP-ULTRA-001',
                'category_index' => 0, // Electronics
                'price' => 999.99,
                'quantity' => 15,
                'status' => 'active',
            ],
            [
                'name' => 'Wireless Noise-Cancelling Headphones',
                'sku' => 'AUD-WNC-002',
                'category_index' => 0, // Electronics
                'price' => 199.99,
                'quantity' => 50,
                'status' => 'active',
            ],
            [
                'name' => 'Smart Watch Pro',
                'sku' => 'WAT-SMART-003',
                'category_index' => 0, // Electronics
                'price' => 249.50,
                'quantity' => 4, // Low stock!
                'status' => 'active',
            ],
            [
                'name' => 'Organic Cotton T-Shirt',
                'sku' => 'APP-TSH-004',
                'category_index' => 1, // Clothing
                'price' => 24.99,
                'quantity' => 120,
                'status' => 'active',
            ],
            [
                'name' => 'Slim Fit Denim Jeans',
                'sku' => 'APP-JNS-005',
                'category_index' => 1, // Clothing
                'price' => 59.90,
                'quantity' => 0, // Out of stock!
                'status' => 'active',
            ],
            [
                'name' => 'Stainless Steel Coffee Maker',
                'sku' => 'KIT-COF-006',
                'category_index' => 2, // Home & Kitchen
                'price' => 89.95,
                'quantity' => 25,
                'status' => 'active',
            ],
            [
                'name' => 'Ergonomic Office Chair',
                'sku' => 'FUR-CHR-007',
                'category_index' => 2, // Home & Kitchen
                'price' => 189.00,
                'quantity' => 8, // Low stock!
                'status' => 'inactive', // Inactive product!
            ]
        ];

        foreach ($sampleProducts as $pData) {
            $cat = $categoryModels[$pData['category_index']];
            
            $product = Product::create([
                'name' => $pData['name'],
                'sku' => $pData['sku'],
                'category_id' => $cat->id,
                'price' => $pData['price'],
                'quantity' => $pData['quantity'],
                'status' => $pData['status'],
            ]);

            // Seed initial stock movement for the quantities
            if ($product->quantity > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $product->quantity,
                    'reference' => 'Initial inventory seeding',
                ]);
            }
        }
    }
}
