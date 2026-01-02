<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Laptops',
                'slug' => 'laptops',
                'description' => 'High performance laptops for work and gaming.',
            ],
            [
                'name' => 'Smartphones',
                'slug' => 'smartphones',
                'description' => 'Latest generation smartphones with amazing cameras.',
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Headphones, chargers, and other accessories.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
