<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workout;
use App\Models\Exercise;
use Illuminate\Http\Request;
use App\Http\Resources\ExerciseResource;

class ExerciseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Workout $workout, Request $request)
    {
        $this->authorize('view', $workout);

        return ExerciseResource::collection($workout->exercises()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Workout $workout)
    {
        // Authorize via ExercisePolicy using the parent workout context
        $this->authorize('create', [Exercise::class, $workout]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sets' => 'required|integer',
            'reps' => 'required|integer',
            'weight' => 'nullable|numeric',
        ]);

        $exercise = $workout->exercises()->create($validated);

        return (new ExerciseResource($exercise))
            ->response()
            ->setStatusCode(201);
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
    public function update(Request $request, Workout $workout, Exercise $exercise)
    {
        $this->authorize('update', $exercise);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'sets' => 'sometimes|required|integer',
            'reps' => 'sometimes|required|integer',
            'weight' => 'nullable|numeric',
        ]);

        $exercise->update($validated);
        return new ExerciseResource($exercise->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Workout $workout, Exercise $exercise)
    {
        $this->authorize('delete', $exercise);
        $exercise->delete();
        return response()->noContent();
    }
}
