<?php

namespace App\Policies;

use App\Models\Exercise;
use App\Models\User;
use App\Models\Workout;

class ExercisePolicy
{
    /**
     * Determine whether the user can create an exercise for the given workout.
     */
    public function create(User $user, Workout $workout): bool
    {
        return (int) $workout->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can view the exercise.
     */
    public function view(User $user, Exercise $exercise): bool
    {
        return (int) $exercise->workout->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can update the exercise.
     */
    public function update(User $user, Exercise $exercise): bool
    {
        return (int) $exercise->workout->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can delete the exercise.
     */
    public function delete(User $user, Exercise $exercise): bool
    {
        return (int) $exercise->workout->user_id === (int) $user->id;
    }
}

