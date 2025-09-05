<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = (array) $this->resource;

        // Ensure consistent numeric types
        $countsByDay = array_map(fn ($x) => [
            'date' => (string) $x['date'],
            'count' => (int) $x['count'],
        ], $data['counts_by_day'] ?? []);

        $monthly = array_map(fn ($m) => [
            'month' => (string) $m['month'],
            'label' => (string) $m['label'],
            'count' => (int) $m['count'],
        ], $data['monthly_trend'] ?? []);

        $weekly = array_map(fn ($w) => [
            'week_start' => (string) $w['week_start'],
            'volume' => (float) $w['volume'],
        ], $data['weekly_volume'] ?? []);

        $topExercisesRaw = $data['top_exercises'] ?? [];
        $topExercises = [];
        foreach ($topExercisesRaw as $row) {
            // Support Eloquent collection rows or arrays
            $name = is_array($row) ? ($row['name'] ?? null) : ($row->name ?? null);
            $total = is_array($row) ? ($row['total'] ?? 0) : ($row->total ?? 0);
            $topExercises[] = [
                'name' => (string) $name,
                'total' => (int) $total,
            ];
        }

        $prs = array_map(fn ($p) => [
            'name' => (string) ($p['name'] ?? ''),
            'max_weight' => (float) ($p['max_weight'] ?? 0),
            'est_1rm' => (float) ($p['est_1rm'] ?? 0),
        ], $data['prs'] ?? []);

        return [
            'total_workouts' => (int) ($data['total_workouts'] ?? 0),
            'workouts_last_7_days' => (int) ($data['workouts_last_7_days'] ?? 0),
            'recent_workout_date' => $data['recent_workout_date'] ? (string) $data['recent_workout_date'] : null,
            'total_exercises' => (int) ($data['total_exercises'] ?? 0),
            'avg_exercises_per_workout' => (float) ($data['avg_exercises_per_workout'] ?? 0),
            'total_volume' => (float) ($data['total_volume'] ?? 0),
            'streak_days' => (int) ($data['streak_days'] ?? 0),
            'counts_by_day' => $countsByDay,
            'monthly_trend' => $monthly,
            'weekly_volume' => $weekly,
            'top_exercises' => $topExercises,
            'prs' => $prs,
        ];
    }
}

