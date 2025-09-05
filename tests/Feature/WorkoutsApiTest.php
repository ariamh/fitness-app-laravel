<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Carbon\Carbon;

class WorkoutsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_only_authenticated_user_workouts(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $w1 = Workout::factory()->create(['user_id' => $user->id, 'workout_date' => '2025-09-01']);
        $w2 = Workout::factory()->create(['user_id' => $other->id, 'workout_date' => '2025-09-02']);

        Sanctum::actingAs($user);
        $res = $this->getJson('/api/workouts');
        $res->assertOk();
        $data = $res->json('data');
        $this->assertCount(1, $data);
        $this->assertSame($w1->id, $data[0]['id']);
    }

    public function test_store_enforces_unique_date_per_user(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $date = '2025-09-05';
        Workout::factory()->create(['user_id' => $user->id, 'workout_date' => $date]);

        $res = $this->postJson('/api/workouts', ['workout_date' => $date]);
        $res->assertStatus(422);
        $res->assertJsonValidationErrors('workout_date');
    }

    public function test_update_respects_ownership_and_unique_rule(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $w1 = Workout::factory()->create(['user_id' => $user->id, 'workout_date' => '2025-09-01']);
        $w2 = Workout::factory()->create(['user_id' => $user->id, 'workout_date' => '2025-09-02']);

        // Try to update w2 to date of w1 -> should 422
        $res = $this->putJson('/api/workouts/'.$w2->id, ['workout_date' => '2025-09-01']);
        $res->assertStatus(422);

        // Update w2 to a new date -> 200
        $res2 = $this->putJson('/api/workouts/'.$w2->id, ['workout_date' => '2025-09-03']);
        $res2->assertOk();
        $this->assertSame('2025-09-03', $res2->json('data.workout_date'));

        // Another user cannot update
        $other = User::factory()->create();
        Sanctum::actingAs($other);
        $res3 = $this->putJson('/api/workouts/'.$w1->id, ['workout_date' => '2025-09-04']);
        $res3->assertStatus(403);
    }

    public function test_destroy_deletes_workout(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $w = Workout::factory()->create(['user_id' => $user->id]);
        $res = $this->deleteJson('/api/workouts/'.$w->id);
        $res->assertNoContent();
        $this->assertDatabaseMissing('workouts', ['id' => $w->id]);
    }
}

