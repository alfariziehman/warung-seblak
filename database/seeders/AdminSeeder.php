<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Seblak',
            'email' => 'admin@seblak.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Seblak No. 1, Jakarta',
        ]);

        // Create Cashier User
        User::create([
            'name' => 'Kasir Seblak',
            'email' => 'kasir@seblak.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'phone' => '081234567891',
            'address' => 'Jl. Seblak No. 2, Jakarta',
        ]);

        // Create Sample Customer
        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567892',
            'address' => 'Jl. Customer No. 1, Jakarta',
        ]);

        // Create Categories
        $categories = [
            [
                'name' => 'Seblak Basah',
                'description' => 'Seblak dengan kuah yang gurih dan pedas',
                'is_active' => true,
            ],
            [
                'name' => 'Seblak Kering',
                'description' => 'Seblak tanpa kuah dengan bumbu kering',
                'is_active' => true,
            ],
            [
                'name' => 'Minuman',
                'description' => 'Berbagai minuman segar',
                'is_active' => true,
            ],
            [
                'name' => 'Snack',
                'description' => 'Camilan pelengkap',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Seblak Kerupuk Original',
                'description' => 'Seblak kerupuk dengan bumbu original, level pedas sedang',
                'price' => 15000,
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Seblak Ceker Pedas',
                'description' => 'Seblak dengan ceker ayam, level pedas tinggi',
                'price' => 20000,
                'stock' => 30,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Seblak Bakso Komplit',
                'description' => 'Seblak dengan bakso, sosis, dan telur',
                'price' => 25000,
                'stock' => 40,
                'is_available' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Seblak Kering Maicih',
                'description' => 'Seblak kering dengan bumbu maicih yang pedas',
                'price' => 12000,
                'stock' => 60,
                'is_available' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Es Teh Manis',
                'description' => 'Teh manis dingin yang segar',
                'price' => 5000,
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Es Jeruk',
                'description' => 'Jeruk peras segar dengan es',
                'price' => 8000,
                'stock' => 80,
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
