<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\CourseController;

use App\Http\Controllers\StudentController;

use Illuminate\Support\Facades\Route;

// student routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentController::class, 'student'])->name('student-dashbord');
});

// login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'signIn'])->name('login.signIn');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/users', [DashboardController::class, 'users'])->name('users');
    Route::get('/dashboard/progress', [DashboardController::class, 'progress'])->name('progress');
    Route::get('/dashboard/course', [DashboardController::class, 'course'])->name('course');

    Route::get('/course/create', [CourseController::class,'create'])->name('create-course');
    Route::post('/courses', [CourseController::class, 'store'])->name('store');

    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('course-show');
    Route::post('/courses/{course}/section', [CourseController::class, 'storeSection'])->name('create-section');
    Route::get('/sections/{section}/lessons/show', [CourseController::class, 'lessonShow'])->name('lesson-show');
    Route::post('/sections/{section}/lesson/create', [CourseController::class, 'storeLesson'])->name('create-lesson');
    

    Route::get('/dashboard/enrollment', [DashboardController::class, 'enrollment'])->name('enrollment');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
});

// instructor routes
Route::middleware(['auth', 'role:instructor'])->group(function () {
    Route::get('/teacher/dashboard', [InstructorController::class, 'teacherdashboard'])->name('teacher-dashboard');
    Route::get('/teacher/course', [InstructorController::class, 'teachercourse'])->name('teacher-course');
    Route::get('/teacher/progress', [InstructorController::class, 'teacherprogress'])->name('teacher-progress');

});
