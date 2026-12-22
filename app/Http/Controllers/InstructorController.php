<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstructorController extends Controller
{
       public function  teacherdashboard() {
        return view('teacher.teacher-dashboard');
    }
}
