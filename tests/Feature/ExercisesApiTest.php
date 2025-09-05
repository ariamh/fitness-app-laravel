<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\Exercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ExercisesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_and_crud_nested_exercises(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $workout = Workout::factory()->create(['user_id' => $user->id]);

        // Initially empty
        $resIndex = $this->getJson("/api/workouts/{$workout->id}/exercises");
        $resIndex->assertOk();
        $this->assertCount(0, $resIndex->json('data'));

        // Create
        $payload = ['name' => 'Squat', 'sets' => 3, 'reps' => 5, 'weight' => 100];
        $resCreate = $this->postJson("/api/workouts/{$workout->id}/exercises", $payload);
        $resCreate->assertStatus(201);
        $exId = $resCreate->json('data.id');

        // Update
        $resUpdate = $this->putJson("/api/workouts/{$workout->id}/exercises/{$exId}", ['reps' => 6]);
        $resUpdate->assertOk();
        $this->assertSame(6, $resUpdate->json('data.reps'));

        // Delete
        $resDelete = $this->deleteJson("/api/workouts/{$workout->id}/exercises/{$exId}");
        $resDelete->assertNoContent();
        $this->assertDatabaseMissing('exercises', ['id' => $exId]);
    }

    public function test_cannot_access_others_workout_exercises(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $workout = Workout::factory()->create(['user_id' => $owner->id]);
        $exercise = Exercise::factory()->create(['workout_id' => $workout->id]);

        Sanctum::actingAs($other);

        $this->getJson("/api/workouts/{$workout->id}/exercises")->assertStatus(403);
        $this->postJson("/api/workouts/{$workout->id}/exercises", ['name' => 'X', 'sets' => 1, 'reps' => 1])->assertStatus(403);
        $this->putJson("/api/workouts/{$workout->id}/exercises/{$exercise->id}", ['reps' => 2])->assertStatus(403);
        $this->deleteJson("/api/workouts/{$workout->id}/exercises/{$exercise->id}")->assertStatus(403);
    }
}

