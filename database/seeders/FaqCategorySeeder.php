<?php

namespace Database\Seeders;

use App\Models\FaqCategory;
use Illuminate\Database\Seeder;

class FaqCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Overview',
                'slug' => 'overview',
                'description' => 'General questions about our services',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Costs and Payments',
                'slug' => 'costs-and-payments',
                'description' => 'Questions about pricing and payment methods',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Safety and Security',
                'slug' => 'safety-and-security',
                'description' => 'Security and safety related questions',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            FaqCategory::create($category);
        }
    }
}
