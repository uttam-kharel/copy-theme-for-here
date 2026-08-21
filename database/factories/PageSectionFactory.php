<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PageSectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => $this->faker->unique()->slug(2),
            'name' => $this->faker->words(2, true),
            'heading' => $this->faker->sentence(4),
            'subheading' => $this->faker->sentence(8),
            'body' => $this->faker->paragraph(),
            'content' => [],
            'is_visible' => true,
            'sort_order' => 0,
        ];
    }
}
