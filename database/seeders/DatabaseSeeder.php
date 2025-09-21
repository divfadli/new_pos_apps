<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::create(['name' => 'Administrator']);
        $cashierRole = Role::create(['name' => 'Kasir']);
        $managerRole = Role::create(['name' => 'Pimpinan']);

        // Create users
        User::create([
            'role_id' => $adminRole->id,
            'name' => 'Administrator',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => $cashierRole->id,
            'name' => 'Kasir 1',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => $managerRole->id,
            'name' => 'Pimpinan',
            'email' => 'pimpinan@pos.com',
            'password' => Hash::make('password'),
        ]);

        // Create categories
        $categories = [
            'Makanan Utama',
            'Minuman',
            'Dessert',
            'Snack',
            'Paket Hemat'
        ];

        foreach ($categories as $category) {
            Category::create(['category_name' => $category]);
        }

        // Create sample products
        $products = [
            ['category_id' => 1, 'product_name' => 'Nasi Goreng Spesial', 'product_price' => 25000, 'stock' => 50, 'product_description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar'],
            ['category_id' => 1, 'product_name' => 'Ayam Bakar', 'product_price' => 30000, 'stock' => 30, 'product_description' => 'Ayam bakar dengan bumbu khas restoran'],
            ['category_id' => 1, 'product_name' => 'Gado-gado', 'product_price' => 20000, 'stock' => 40, 'product_description' => 'Gado-gado segar dengan bumbu kacang'],
            ['category_id' => 2, 'product_name' => 'Es Teh Manis', 'product_price' => 8000, 'stock' => 100, 'product_description' => 'Es teh manis segar'],
            ['category_id' => 2, 'product_name' => 'Jus Jeruk', 'product_price' => 15000, 'stock' => 50, 'product_description' => 'Jus jeruk segar tanpa gula'],
            ['category_id' => 3, 'product_name' => 'Es Krim Vanilla', 'product_price' => 12000, 'stock' => 25, 'product_description' => 'Es krim vanilla premium'],
            ['category_id' => 4, 'product_name' => 'Keripik Singkong', 'product_price' => 10000, 'stock' => 60, 'product_description' => 'Keripik singkong renyah'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}