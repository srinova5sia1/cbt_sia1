<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnswerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question_id' => Question::factory(),
            'is_correct' => false,
            'text' => fake()->sentence(4),
            'is_active' => true,
        ];
    }
}