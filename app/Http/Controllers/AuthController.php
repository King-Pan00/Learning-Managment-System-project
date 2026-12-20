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

    public function store(Request $request) {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,instructor,student',

        ]);

           User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'role' => $validate['role'],
        ]);

        return redirect()->back()->with('success', 'User Create successful');
        
     }

     public function signIn(Request $request) {
           if (!Auth::attempt($request->only('email', 'password'))) {
                return back()->withErrors(['email' => 'wrong email or password']);
           }

           $request->session()->regenerate();

           return match(Auth::user()->role) {
            'admin' => redirect()->route('dashboard'),
            'instructors' => redirect()->route('instructors'),
            'student' => redirect()->route('students'),
           };
     }

     
}
