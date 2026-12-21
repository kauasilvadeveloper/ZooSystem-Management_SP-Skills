<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// USER REGISTER ROUTES
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.auth');

// USER LOGIN ROUTES
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth');

Route::get('animals.json', [AnimalController::class, 'indexAPI']);
Route::get('animals.json/{name}', [AnimalController::class, 'showAPI']);

Route::middleware('auth')->group(function () {
    // Dashboard route
    Route::get('animals', [AnimalController::class, 'index'])->name('dashboard');

    // Create animal routes
    Route::get('animals/new', [AnimalController::class, 'create'])->name('animal.create');
    Route::post('animals/new', [AnimalController::class, 'store'])->name('animal.store');

    // Update animal routes
    Route::get('animals/edit/{id}', [AnimalController::class, 'edit'])->name('animal.edit');
    Route::put('animals/edit/{id}', [AnimalController::class, 'update'])->name('animal.update');

    // Delete animal route
    Route::delete('animals/delete/{id}', [AnimalController::class, 'destroy'])->name('animals.delete');

    // Increment visit
    Route::post('/animals/{id}/visit', [AnimalController::class, 'incrementVisits'])->name('animal.visit');
});
