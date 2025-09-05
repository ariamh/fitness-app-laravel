<?php

namespace App\Http\Controllers\Api;

use App\Models\Workout;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateWorkoutRequest;
use Illuminate\Validation\Rule;
use App\Http\Resources\WorkoutResource;
use Illuminate\Database\QueryException;

class WorkoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $workouts = $request->user()
            ->workouts()
            ->orderBy('workout_date', 'desc')
            ->get();

        return WorkoutResource::collection($workouts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'workout_date' => [
                'required',
                'date',
                Rule::unique('workouts', 'workout_date')->where(fn ($q) => $q->where('user_id', $userId)),
            ],
        ]);

        $data = array_merge($validated, ['user_id' => $userId]);

        try {
            $workout = Workout::create($data);
        } catch (QueryException $e) {
            // Handle unique constraint race/DB error as validation error
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => [
                    'workout_date' => ['The workout date has already been taken.'],
                ],
            ], 422);
        }

        return (new WorkoutResource($workout))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWorkoutRequest $request, Workout $workout)
    {
        $this->authorize('update', $workout);

        $validated = $request->validated();
        try {
            $workout->update($validated);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => [
                    'workout_date' => ['The workout date has already been taken.'],
                ],
            ], 422);
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return new WorkoutResource($workout->fresh());
        }

        return redirect()->route('dashboard')
            ->with('success', 'Workout updated successfully.')
            ->setStatusCode(303); // ensure follow-up is GET
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Workout $workout)
    {
        $this->authorize('delete', $workout);

        $workout->delete();
        return response()->noContent();
    }
}
