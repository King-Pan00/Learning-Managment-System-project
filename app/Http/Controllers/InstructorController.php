<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstructorController extends Controller
{
       public function  teacherdashboard() {
        return view('teacher.teacher-dashboard');
    }

    public function teachercourse() {
        return view('teacher.course');
    }
    
      public function teacherprogress() {
        return view('teacher.progress');
    }
}

