<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Coffee',      'slug' => 'coffee',      'sort_order' => 1],
            ['name' => 'Otherdrinks', 'slug' => 'otherdrinks', 'sort_order' => 2],
            ['name' => 'Food',        'slug' => 'food',        'sort_order' => 3],
            ['name' => 'Bean',        'slug' => 'bean',        'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
