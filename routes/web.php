<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});


//dashboard route
Route::get('/dashboard', function() {
    return view('dashboard');
})->name('dashboard');


Route::get('/dashboard/students',[DashboardController::class,'students'])->name('students');
Route::get('/dashboard/instructors', [DashboardController::class, 'instructors'])->name('instructors');
