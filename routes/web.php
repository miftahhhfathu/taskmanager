<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

// Rute untuk proyek
Route::resource('projects', ProjectController::class);
Route::resource('tasks', TaskController::class);
Route::resource('members', MemberController::class);

// Rute untuk pendaftaran dan login
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::resource('projects', ProjectController::class);
Route::resource('tasks', TaskController::class);
Route::resource('users', UserController::class);

// Rute untuk logout (menggunakan POST)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute dashboard yang dilindungi oleh middleware 'auth'
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');