<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WorkoutController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\StatsController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('workouts', WorkoutController::class)->middleware('auth:sanctum');
Route::apiResource('workouts.exercises', ExerciseController::class)->scoped()->middleware('auth:sanctum');
Route::get('stats', [StatsController::class, 'index'])->middleware('auth:sanctum');
