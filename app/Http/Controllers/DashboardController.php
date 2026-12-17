<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function students() {
        return view('students');
    }

    public function instructors() {
        return view('instructors');
    }
}
