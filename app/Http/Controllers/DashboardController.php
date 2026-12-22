<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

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

    public function students() {
        return view('students');
    }

    public function instructors() {
        return view('instructors');
    }

    public function login() {
        return view('login');
    }

    public function register() {
        return view('register');
    }
   
    public function  teacherdashboard() {
        return view('teacher.teacher-dashboard');
    }
}
