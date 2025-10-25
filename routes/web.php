<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


//ROTTE PER LA GESTIONE USER
// - Rotta per Registrarsi al social

Route::post('/register', [UserController::class, 'register'])->name('register');

// - Rotta per effettuare il login
Route::post('/login', [UserController::class, 'login'])->name('login');

// - Rotta per effettuare il logout
Route::post('/logout', [UserController::class, 'logout'])->name('logout');


// Rotta per la homepage
Route::get('/homepage', [UserController::class, 'homepage'])->name('homepage');

Route::get('/profile', [UserController::class, 'profile'])->name('profilo');