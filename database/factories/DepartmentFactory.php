<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'slug' => $this->faker->unique()->slug(2),
            'tagline' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(),
            'icon' => 'stethoscope',
            'is_visible' => true,
            'sort_order' => 0,
        ];
    }
}
