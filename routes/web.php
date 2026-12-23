<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstructorController;
use Illuminate\Support\Facades\Route;

  
Route::middleware('auth', 'role:student')->group(function() {

 Route::get('/student-dashboard', function () {
    return view('student-dashboard');
 });
}); 



// login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'signIn'])->name('login.signIn');

//logout
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


/////////////// admin routs
Route::middleware(['auth', 'role:admin'])->group(function() {

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/users', [DashboardController::class, 'users'])->name('users');
Route::get('/dashboard/progress', [DashboardController::class, 'progress'])->name('progress');
Route::get('/dashboard/course', [DashboardController::class, 'course'])->name('course');


Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

});

//////////teacher rout

Route::middleware(['auth', 'role:instructor'])->group(function() {

Route::get('/teacher/dashboard', [InstructorController::class, 'teacherdashboard'])->name('teacher-dashboard');

});

