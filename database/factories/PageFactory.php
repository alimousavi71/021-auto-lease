<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->sentence(3);

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'content' => $this->faker->paragraphs(rand(3, 8), true),
            'page_title' => $this->faker->sentence(6),
            'meta_description' => $this->faker->sentence(10),
            'meta_keywords' => $this->faker->words(5, true),
            'is_active' => $this->faker->boolean(80), // 80% chance of being active
        ];
    }
}
