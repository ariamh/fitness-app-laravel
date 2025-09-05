<?php

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    protected $model = Exercise::class;

    public function definition(): array
    {
        return [
            'workout_id' => Workout::factory(),
            'name' => fake()->randomElement(['Squat', 'Bench Press', 'Deadlift', 'Pull-up', 'Overhead Press']),
            'sets' => fake()->numberBetween(3, 5),
            'reps' => fake()->numberBetween(3, 12),
            'weight' => fake()->randomFloat(2, 20, 200),
        ];
    }
}

