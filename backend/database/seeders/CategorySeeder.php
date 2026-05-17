<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fine Art',
                'slug' => 'fine-art',
                'description' => 'Paintings, sculptures, and other fine art pieces',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Antiques',
                'slug' => 'antiques',
                'description' => 'Vintage and antique furniture, collectibles, and decorative items',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Jewelry',
                'slug' => 'jewelry',
                'description' => 'Fine jewelry, watches, and luxury accessories',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Collectibles',
                'slug' => 'collectibles',
                'description' => 'Rare collectibles, memorabilia, and unique items',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Contemporary Art',
                'slug' => 'contemporary-art',
                'description' => 'Modern and contemporary art pieces',
                'is_active' => true,
                'sort_order' => 5,
                'parent_id' => 1, // Child of Fine Art
            ],
            [
                'name' => 'Impressionist Art',
                'slug' => 'impressionist-art',
                'description' => 'Impressionist and post-impressionist paintings',
                'is_active' => true,
                'sort_order' => 6,
                'parent_id' => 1, // Child of Fine Art
            ],
            [
                'name' => 'Furniture',
                'slug' => 'furniture',
                'description' => 'Antique and vintage furniture pieces',
                'is_active' => true,
                'sort_order' => 7,
                'parent_id' => 2, // Child of Antiques
            ],
            [
                'name' => 'Ceramics',
                'slug' => 'ceramics',
                'description' => 'Antique ceramics, pottery, and porcelain',
                'is_active' => true,
                'sort_order' => 8,
                'parent_id' => 2, // Child of Antiques
            ],
            [
                'name' => 'Diamonds',
                'slug' => 'diamonds',
                'description' => 'Diamond jewelry and loose diamonds',
                'is_active' => true,
                'sort_order' => 9,
                'parent_id' => 3, // Child of Jewelry
            ],
            [
                'name' => 'Watches',
                'slug' => 'watches',
                'description' => 'Luxury and vintage watches',
                'is_active' => true,
                'sort_order' => 10,
                'parent_id' => 3, // Child of Jewelry
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }
}
