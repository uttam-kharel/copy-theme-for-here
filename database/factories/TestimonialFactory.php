<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_name' => $this->faker->name(),
            'location' => $this->faker->city(),
            'quote' => $this->faker->paragraph(),
            'rating' => 5,
            'is_visible' => true,
            'sort_order' => 0,
        ];
    }
}
