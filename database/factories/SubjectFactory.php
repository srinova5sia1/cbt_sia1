<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Bahasa Indonesia',
                'Matematika',
                'Bahasa Inggris',
            ]),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}