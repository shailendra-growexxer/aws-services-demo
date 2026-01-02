<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $laptops = Category::where('slug', 'laptops')->first();
        $phones = Category::where('slug', 'smartphones')->first();
        $accessories = Category::where('slug', 'accessories')->first();

        $products = [
            [
                'category' => $laptops,
                'name' => 'Aurora Pro 15\" Laptop',
                'slug' => 'aurora-pro-15',
                'price' => 1499.99,
                'stock' => 10,
                'image_url' => 'https://via.placeholder.com/400x300?text=Laptop+Pro',
                'description' => 'Powerful 15\" laptop with Intel i7, 16GB RAM, and 1TB SSD.',
                'is_featured' => true,
            ],
            [
                'category' => $laptops,
                'name' => 'Nebula Air 13\" Ultrabook',
                'slug' => 'nebula-air-13',
                'price' => 999.99,
                'stock' => 20,
                'image_url' => 'https://via.placeholder.com/400x300?text=Ultrabook',
                'description' => 'Lightweight ultrabook with all–day battery life.',
                'is_featured' => false,
            ],
            [
                'category' => $phones,
                'name' => 'GalaxyNova X Phone',
                'slug' => 'galaxynova-x',
                'price' => 799.00,
                'stock' => 30,
                'image_url' => 'https://via.placeholder.com/400x300?text=Smartphone',
                'description' => 'Flagship smartphone with triple–lens camera.',
                'is_featured' => true,
            ],
            [
                'category' => $accessories,
                'name' => 'CloudSound Wireless Headphones',
                'slug' => 'cloudsound-headphones',
                'price' => 199.00,
                'stock' => 50,
                'image_url' => 'https://via.placeholder.com/400x300?text=Headphones',
                'description' => 'Noise–cancelling wireless over–ear headphones.',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $data) {
            if (!$data['category']) {
                continue;
            }

            Product::create([
                'category_id' => $data['category']->id,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'image_url' => $data['image_url'],
                'is_featured' => $data['is_featured'],
            ]);
        }
    }
}
