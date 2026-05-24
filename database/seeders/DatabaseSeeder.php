<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Product::create([
    'title' => 'Running Shoe Black',
    'brand' => 'Nike',
    'img' => 'shoe1.jpg',
    'sellPrice' => 120.00,
    'category' => 'men',
    'rating' => 4.5
]);

Product::create([
    'title' => 'Casual Sneaker White',
    'brand' => 'Adidas',
    'img' => 'shoe2.jpg',
    'sellPrice' => 90.00,
    'category' => 'women',
    'rating' => 4.8
]);
    }
}
