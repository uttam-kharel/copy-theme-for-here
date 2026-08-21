<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->words(3, true),
            'description' => $this->faker->paragraph(),
            'icon' => 'stethoscope',
            'is_visible' => true,
            'sort_order' => 0,
        ];
    }
}
