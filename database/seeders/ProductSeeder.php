<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Kaos Polos', 'Kaos katun nyaman untuk sehari-hari.', 75000, 40, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500'],
            ['Celana Jeans', 'Celana jeans potongan slim fit.', 150000, 25, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500'],
            ['Jaket Fashion', 'Jaket ringan untuk gaya kasual.', 200000, 15, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500'],
            ['Celana Wanita', 'Celana wanita bahan adem dan elegan.', 125000, 20, 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=500'],
        ];

        foreach ($products as [$name, $description, $price, $stock, $image]) {
            Product::updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'price' => $price, 'stock' => $stock, 'image_url' => $image]
            );
        }
    }
}
