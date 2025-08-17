<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

         $products = new Product();
        for ($i = 1; $i <= 10; $i++) {
            $products::create([
                'name' => 'Product ' . $i,
                'description' => 'Description for product ' . $i,
                'price' => rand(100, 1000),
                'quantity' => rand(1, 50),
                'image' => 'product' . $i . '.jpg',
                'stock' => rand(0, 100),
                'status' => (bool)rand(0, 1),
            ]);
        }
    }
}
