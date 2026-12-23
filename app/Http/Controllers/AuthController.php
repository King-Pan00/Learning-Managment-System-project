<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller

{
    public function register() {
        return view('register');

    }

    public function login() {
        return view('login');
    }

    //sign up

    public function store(Request $request) {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,instructor,student',

        ]);


          $user =  User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'role' => $validate['role'],
        ]);

        
        return redirect()->back()->with('success', 'User Create successful');
        
     } 

     //login
     public function signIn(Request $request)
        {
            $signIn = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt($signIn)) {
                $request->session()->regenerate();

                return match (Auth::user()->role) {
                    'admin' => redirect()->route('dashboard'),
                    'instructor' => redirect()->route('teacher-dashboard'),
                    'student' => redirect('/student-dashboard'),
                    default => redirect('/login'),
                };
            }

            // Outside the if block: runs when Auth::attempt() fails
            return back()->withErrors([
                'email' => 'Incorrect email or password.',
            ])->onlyInput('email');
        }

    

       //logout
        public function logout(Request $request) {
             Auth::logout();
            
             $request->session()->invalidate();
            $request->session()->regenerateToken();

             return redirect()->route('login');

        }

}

    

