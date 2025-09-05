<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\Exercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_stats_endpoint_returns_expected_shape(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $w1 = Workout::factory()->create([
            'user_id' => $user->id,
            'workout_date' => now()->subDays(1)->toDateString(),
        ]);
        $w2 = Workout::factory()->create([
            'user_id' => $user->id,
            'workout_date' => now()->toDateString(),
        ]);

        Exercise::factory()->create([
            'workout_id' => $w1->id,
            'name' => 'Squat',
            'sets' => 3,
            'reps' => 5,
            'weight' => 100,
        ]);

        $res = $this->getJson('/api/stats');
        $res->assertOk();
        $res->assertJsonStructure([
            'data' => [
                'total_workouts',
                'workouts_last_7_days',
                'recent_workout_date',
                'total_exercises',
                'avg_exercises_per_workout',
                'total_volume',
                'top_exercises',
                'counts_by_day',
                'streak_days',
                'monthly_trend',
                'weekly_volume',
                'prs',
            ],
        ]);
    }
}

