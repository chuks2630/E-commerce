<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create regular user
        User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create sample products
        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life.',
                'price' => 199.99,
                'stock' => 50,
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Advanced fitness tracking and notifications on your wrist.',
                'price' => 299.99,
                'stock' => 30,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 multiport adapter with 4K HDMI and fast charging.',
                'price' => 49.99,
                'stock' => 100,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB backlit gaming keyboard with tactile switches.',
                'price' => 149.99,
                'stock' => 25,
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic design with precision tracking and long battery.',
                'price' => 79.99,
                'stock' => 60,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}