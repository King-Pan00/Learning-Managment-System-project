<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course; 
use App\Models\User;
use App\Models\Section;

class DashboardController extends Controller
{
  
  public function index() {
   $totalStudent = User::where('role', 'student')->count();
   $totalInstructor = User::where('role', 'instructor')->count();
   $totalAdmin = User::where('role', 'admin')->count();


   return view('admin-dashboard', compact(
    'totalStudent',
    'totalInstructor',
    'totalAdmin',
   ));


    return view('admin-dashboard');
  }

    public function users() {
        return view('users');
    }

    public function progress() {
        return view('progress');
    }

    public function login() {
        return view('login');
    }

    public function register() {
        return view('register');
    }

public function course()
{
    $courses = Course::latest()->get();
    $courseCount = Course::count();

    return view('course', compact('courses', 'courseCount'));
}

   
    public function enrollment() {
        return view('enrollment');
    }
 
    // public function createcourse() {
    //     return viewz('create-course');
    // }
}
