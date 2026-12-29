<?php

namespace Database\Factories;

use App\Models\HomeScreen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomeScreen>
 */
class HomeScreenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hero_title' => fake()->sentence(5),
            'slug' => fake()->unique()->slug(),
            'highlights' => fake()->words(3),
            'welcome_text' => fake()->paragraphs(2, true),
            'date_place' => fake()->city().', '.fake()->date(),
            'subtitle' => fake()->sentence(),
        ];
    }
}
