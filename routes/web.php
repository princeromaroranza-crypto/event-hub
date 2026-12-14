<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('events.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('events.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public & Authenticated Event Routes (Resource Route)
Route::resource('events', EventController::class);

// Authenticated Student/User Routes
Route::middleware('auth')->group(function () {
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])
        ->name('registrations.index');
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])
        ->name('events.register');
    Route::delete('/events/{event}/cancel', [RegistrationController::class, 'destroy'])
        ->name('events.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin-Only Route Group with Prefix & Custom Middleware
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::resource('categories', CategoryController::class);
    });

require __DIR__.'/auth.php';