<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Moxxtizee',
            'email' => 'moxxtizee@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('0769659345'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Main Seller',
            'email' => 'seller@mauzo.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'seller',
        ]);

        // Seed some products
        $macbook = \App\Models\Product::create([
            'name' => 'MacBook Pro',
            'buying_price' => 1500,
            'selling_price' => 2000,
            'stock' => 15,
        ]);

        $iphone = \App\Models\Product::create([
            'name' => 'iPhone 15',
            'buying_price' => 800,
            'selling_price' => 1100,
            'stock' => 5,
        ]);

        // Seed some sales
        \App\Models\Sale::create([
            'product_id' => $macbook->id,
            'quantity' => 2,
            'total_price' => 4000,
            'profit' => 1000,
        ]);

        \App\Models\Sale::create([
            'product_id' => $iphone->id,
            'quantity' => 1,
            'total_price' => 1100,
            'profit' => 300,
        ]);
    }
}
