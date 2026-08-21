<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Dr. '.$this->faker->unique()->name(),
            'designation' => $this->faker->jobTitle(),
            'qualification' => 'MBBS, MD',
            'education' => $this->faker->sentence(),
            'experience_years' => $this->faker->numberBetween(5, 30),
            'opd_times' => 'Mon–Fri: 9:00 AM – 5:00 PM',
            'achievements' => $this->faker->sentence(),
            'languages' => 'English, Hindi',
            'bio' => $this->faker->paragraph(),
            'department_id' => null,
            'is_visible' => true,
            'sort_order' => 0,
        ];
    }
}
