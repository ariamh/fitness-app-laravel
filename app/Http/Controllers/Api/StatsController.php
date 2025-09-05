<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\StatsResource;

class StatsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $totalWorkouts = DB::table('workouts')->where('user_id', $userId)->count();

        $today = Carbon::today();
        $from = $today->copy()->subDays(6);

        $last7Rows = DB::table('workouts')
            ->select('workout_date')
            ->where('user_id', $userId)
            ->whereBetween('workout_date', [$from->toDateString(), $today->toDateString()])
            ->get();
        $last7 = [];
        foreach ($last7Rows as $row) {
            $d = Carbon::parse($row->workout_date)->toDateString();
            $last7[$d] = ($last7[$d] ?? 0) + 1;
        }

        $countsByDay = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $from->copy()->addDays($i)->toDateString();
            $countsByDay[] = [
                'date' => $date,
                'count' => (int) ($last7[$date] ?? 0),
            ];
        }

        $recentWorkoutDate = DB::table('workouts')
            ->where('user_id', $userId)
            ->orderByDesc('workout_date')
            ->value('workout_date');

        $totalExercises = (int) DB::table('exercises')
            ->join('workouts', 'exercises.workout_id', '=', 'workouts.id')
            ->where('workouts.user_id', $userId)
            ->count();

        $avgExercisesPerWorkout = $totalWorkouts > 0 ? round($totalExercises / $totalWorkouts, 2) : 0;

        $totalVolume = (float) (DB::table('exercises')
            ->join('workouts', 'exercises.workout_id', '=', 'workouts.id')
            ->where('workouts.user_id', $userId)
            ->select(DB::raw('sum(coalesce(weight,0)*reps*sets) as vol'))
            ->value('vol') ?? 0.0);

        $topExercises = DB::table('exercises')
            ->join('workouts', 'exercises.workout_id', '=', 'workouts.id')
            ->where('workouts.user_id', $userId)
            ->select('exercises.name', DB::raw('count(*) as total'))
            ->groupBy('exercises.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Compute streak (consecutive days with workouts up to today)
        $dates = DB::table('workouts')
            ->where('user_id', $userId)
            ->select(DB::raw('date(workout_date) as d'))
            ->groupBy('d')
            ->orderByDesc('d')
            ->pluck('d')
            ->toArray();

        $streak = 0;
        $cursor = Carbon::today();
        $dateSet = array_flip($dates);
        while (isset($dateSet[$cursor->toDateString()])) {
            $streak++;
            $cursor->subDay();
        }

        // Monthly trend (last 6 months including current)
        $startMonth = Carbon::today()->firstOfMonth()->subMonths(5);
        $monthlyRows = DB::table('workouts')
            ->select('workout_date')
            ->where('user_id', $userId)
            ->where('workout_date', '>=', $startMonth->toDateString())
            ->get();
        $monthlyBuckets = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $monthlyBuckets[$key] = 0;
        }
        foreach ($monthlyRows as $row) {
            $key = Carbon::parse($row->workout_date)->format('Y-m');
            if (array_key_exists($key, $monthlyBuckets)) {
                $monthlyBuckets[$key]++;
            }
        }
        $monthlyTrend = [];
        foreach ($monthlyBuckets as $ym => $count) {
            $monthlyTrend[] = [
                'month' => $ym,
                'label' => Carbon::createFromFormat('Y-m', $ym)->format('M Y'),
                'count' => $count,
            ];
        }

        // Weekly volume (last 8 weeks): sum of sets*reps*weight per ISO week
        $weekStart = Carbon::today()->startOfWeek()->subWeeks(7);
        $exerciseRows = DB::table('exercises')
            ->join('workouts', 'exercises.workout_id', '=', 'workouts.id')
            ->where('workouts.user_id', $userId)
            ->where('workouts.workout_date', '>=', $weekStart->toDateString())
            ->select('workouts.workout_date', 'exercises.weight', 'exercises.reps', 'exercises.sets', 'exercises.name')
            ->get();

        $weeklyBuckets = [];
        for ($i = 0; $i < 8; $i++) {
            $ws = $weekStart->copy()->addWeeks($i)->toDateString();
            $weeklyBuckets[$ws] = 0.0;
        }
        foreach ($exerciseRows as $row) {
            $date = Carbon::parse($row->workout_date);
            $ws = $date->copy()->startOfWeek()->toDateString();
            if (!array_key_exists($ws, $weeklyBuckets)) continue;
            $vol = (float) (($row->weight ?? 0) * $row->reps * $row->sets);
            $weeklyBuckets[$ws] += $vol;
        }
        $weeklyVolume = [];
        foreach ($weeklyBuckets as $ws => $vol) {
            $weeklyVolume[] = [
                'week_start' => $ws,
                'volume' => (float) $vol,
            ];
        }

        // Personal Records per exercise name (max weight and estimated 1RM)
        $prsMap = [];
        foreach ($exerciseRows as $row) {
            $name = $row->name ?? 'Unknown';
            $weight = (float) ($row->weight ?? 0);
            $reps = (int) $row->reps;
            $est1rm = $weight > 0 ? $weight * (1 + ($reps / 30)) : 0.0; // Epley formula
            if (!isset($prsMap[$name])) {
                $prsMap[$name] = [
                    'name' => $name,
                    'max_weight' => $weight,
                    'est_1rm' => $est1rm,
                ];
            } else {
                if ($weight > $prsMap[$name]['max_weight']) {
                    $prsMap[$name]['max_weight'] = $weight;
                }
                if ($est1rm > $prsMap[$name]['est_1rm']) {
                    $prsMap[$name]['est_1rm'] = $est1rm;
                }
            }
        }
        $prs = array_values($prsMap);
        usort($prs, fn($a, $b) => $b['est_1rm'] <=> $a['est_1rm']);
        $prs = array_slice($prs, 0, 10);

        return new StatsResource([
            'total_workouts' => $totalWorkouts,
            'workouts_last_7_days' => array_sum(array_column($countsByDay, 'count')),
            'recent_workout_date' => $recentWorkoutDate,
            'total_exercises' => $totalExercises,
            'avg_exercises_per_workout' => $avgExercisesPerWorkout,
            'total_volume' => $totalVolume,
            'top_exercises' => $topExercises,
            'counts_by_day' => $countsByDay,
            'streak_days' => $streak,
            'monthly_trend' => $monthlyTrend,
            'weekly_volume' => $weeklyVolume,
            'prs' => $prs,
        ]);
    }
}
