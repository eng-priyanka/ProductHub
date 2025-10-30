<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show Login Form
     */
    public function showLogin() {
        return view('auth.login');
    }
 
    /**
     * Submit Via username
     */
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['user' => $user]);

           Mail::raw("User {$user->username} has logged in.", function ($msg) {
                $msg->to('info@gmail.com')->subject('Login Notification');
            });

            return redirect('/welcome');
        }

        return back()->with('error', 'Invalid credentials');
    }

    /**
     * Logout
     */
    public function logout() {
        session()->forget('user');
        return redirect('/admin/login');
    }
}