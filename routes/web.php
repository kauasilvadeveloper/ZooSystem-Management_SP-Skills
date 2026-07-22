<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\AuthController;
use \App\Http\Controllers\AnimalController;

Route::get('/', function () {
    return view('welcome');
})->name("home");

//USER REGISTER ROUTES
Route::get("/register",  [AuthController::class, "showRegister"])->name("register");
Route::post("/register",  [AuthController::class, "register"])->name("register.auth");

//USER LOGIN ROUTES
Route::get("/login",  [AuthController::class, "showLogin"])->name("login");
Route::post("/login",  [AuthController::class, "login"])->name("login.auth");

Route::middleware("auth")->group(function (){
   Route::get("animals", [AnimalController::class, "index"])->name("animals");
});
