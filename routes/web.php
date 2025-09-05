<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Workout;
use Inertia\Response;
use App\Http\Controllers\BrandingController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Public logo endpoint
Route::get('/branding/logo', [BrandingController::class, 'logo'])->name('branding.logo');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/workouts', function (): Response {
        return Inertia::render('Workouts/Index');
    })->name('workouts.index');

    Route::get('/workouts/{workout}/edit', function (Workout $workout): Response {
        return Inertia::render('Workouts/Edit', [
            'workout' => $workout,
        ]);
    })->name('workouts.edit');

    // Branding settings
    Route::get('/settings/branding', [BrandingController::class, 'settings'])->name('branding.settings');
    Route::post('/settings/branding/logo', [BrandingController::class, 'updateLogo'])->name('branding.update');
    Route::post('/settings/branding/logo/remove', [BrandingController::class, 'removeLogo'])->name('branding.remove');
});

require __DIR__.'/auth.php';
