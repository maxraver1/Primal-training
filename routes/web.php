<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Trainee Routes
    Route::middleware('role:trainee')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/initiation', [\App\Http\Controllers\InitiationController::class, 'index'])->name('initiation');
        Route::post('/submit-initiation', [\App\Http\Controllers\InitiationController::class, 'store'])->name('initiation.store');

        Route::get('/session/start', [\App\Http\Controllers\WorkoutController::class, 'start'])->name('session.start');
        Route::post('/session/finish/{session}', [\App\Http\Controllers\WorkoutController::class, 'finish'])->name('session.finish');
    });
    
    // Coach Routes
    Route::middleware('role:coach')->group(function () {
        Route::get('/coach/dashboard', [\App\Http\Controllers\CoachController::class, 'dashboard'])->name('coach.dashboard');
        
        // Athlete Management CRUD
        Route::post('/coach/athletes', [\App\Http\Controllers\CoachController::class, 'storeAthlete'])->name('coach.athletes.store');
        Route::get('/coach/athletes/{user}/intel', [\App\Http\Controllers\CoachController::class, 'athleteIntel'])->name('coach.athletes.intel');
        Route::put('/coach/athletes/{user}', [\App\Http\Controllers\CoachController::class, 'updateAthlete'])->name('coach.athletes.update');
        Route::delete('/coach/athletes/{user}', [\App\Http\Controllers\CoachController::class, 'destroyAthlete'])->name('coach.athletes.destroy');

        // Program Forge CRUD
        Route::get('/coach/programs', [\App\Http\Controllers\ProgramController::class, 'index'])->name('coach.programs.index');
        Route::get('/coach/programs/create', [\App\Http\Controllers\ProgramController::class, 'create'])->name('coach.programs.create');
        Route::post('/coach/programs', [\App\Http\Controllers\ProgramController::class, 'store'])->name('coach.programs.store');
        Route::get('/coach/programs/{program}/edit', [\App\Http\Controllers\ProgramController::class, 'edit'])->name('coach.programs.edit');
        Route::put('/coach/programs/{program}', [\App\Http\Controllers\ProgramController::class, 'update'])->name('coach.programs.update');
        Route::delete('/coach/programs/{program}', [\App\Http\Controllers\ProgramController::class, 'destroy'])->name('coach.programs.destroy');
        Route::post('/coach/programs/{program}/assign', [\App\Http\Controllers\ProgramController::class, 'assign'])->name('coach.programs.assign');
    });

    // Profile Identity Hub (Coaches & Trainees)
    Route::get('/identity', [\App\Http\Controllers\CoachController::class, 'identity'])->name('identity.edit');
    Route::post('/identity/update', [\App\Http\Controllers\CoachController::class, 'updateIdentity'])->name('identity.update');
    // Public War Badges
    Route::get('/warcard/{user}', [\App\Http\Controllers\PublicProfileController::class, 'show'])->name('public.warcard');
});

Route::get('/coaches', [\App\Http\Controllers\CoachController::class, 'index'])->name('coaches');
Route::get('/reserve', function() { return view('book'); })->name('reserve');
Route::post('/submit-booking', [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');

Route::get('/locations', function() { return "LOCATIONS COMING SOON"; });

require __DIR__.'/auth.php';
