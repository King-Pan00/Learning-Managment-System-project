<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard routes
Route::get('/dashboard', function () {
    return view('admin-dashboard');
})->name('dashboard');

Route::get('/dashboard/students', [DashboardController::class, 'students'])->name('students');
Route::get('/dashboard/instructors', [DashboardController::class, 'instructors'])->name('instructors');

// login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'signIn'])->name('login.signIn');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

//register
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');