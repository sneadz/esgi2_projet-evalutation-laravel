<?php

use App\Http\Controllers\EscapeRoomController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

// --- Page d'accueil publique ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- Salles : consultation publique ---
Route::get('/escape-rooms', [EscapeRoomController::class, 'index'])->name('escape-rooms.index');
Route::get('/escape-rooms/{escape_room}', [EscapeRoomController::class, 'show'])->name('escape-rooms.show');

// --- Zone authentifiée ---
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Réservations (user + admin)
    Route::resource('reservations', ReservationController::class);

    // --- Zone admin ---
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

        // Gestion des salles
        Route::get('escape-rooms', [EscapeRoomController::class, 'adminIndex'])->name('escape-rooms.index');
        Route::get('escape-rooms/create', [EscapeRoomController::class, 'create'])->name('escape-rooms.create');
        Route::post('escape-rooms', [EscapeRoomController::class, 'store'])->name('escape-rooms.store');
        Route::get('escape-rooms/{escape_room}/edit', [EscapeRoomController::class, 'edit'])->name('escape-rooms.edit');
        Route::put('escape-rooms/{escape_room}', [EscapeRoomController::class, 'update'])->name('escape-rooms.update');
        Route::delete('escape-rooms/{escape_room}', [EscapeRoomController::class, 'destroy'])->name('escape-rooms.destroy');

        // Gestion des thèmes
        Route::get('themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::get('themes/create', [ThemeController::class, 'create'])->name('themes.create');
        Route::post('themes', [ThemeController::class, 'store'])->name('themes.store');
        Route::get('themes/{theme}/edit', [ThemeController::class, 'edit'])->name('themes.edit');
        Route::put('themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
        Route::delete('themes/{theme}', [ThemeController::class, 'destroy'])->name('themes.destroy');
    });
});

require __DIR__.'/auth.php';
