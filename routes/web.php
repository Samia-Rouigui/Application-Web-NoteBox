<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route par défaut - redirection vers home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes d'authentification (publiques)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    
    // Dashboard des tâches - page principale après connexion
    Route::get('/tasks', [TaskController::class, 'index'])->name('index');
    
    // Gestion des tâches
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('choix1');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    
    // Routes pour les détails des tâches (simplifiées)
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('details');
    Route::get('/details/{id?}', [TaskController::class, 'show'])->name('task.details');
    
    // Mise à jour et suppression des tâches
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    // Routes pour les pages de paramètres
    Route::get('/calendrier/{id?}', [TaskController::class, 'showCalendar'])->name('page1');
    Route::get('/repeter/{id?}', [TaskController::class, 'showRepeatSettings'])->name('page2');
    Route::get('/temps/{id?}', [TaskController::class, 'showTimeSettings'])->name('page3');
    Route::get('/rappel/{id?}', [TaskController::class, 'showReminderSettings'])->name('page4');
});

// Redirection pour les utilisateurs connectés
Route::get('/dashboard', function () {
    return redirect()->route('index');
})->middleware('auth')->name('dashboard');

// Route de fallback pour les erreurs 404
Route::fallback(function () {
    return redirect()->route('home');
});
