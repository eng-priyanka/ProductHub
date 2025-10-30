<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    /**
     * login Page
     */
    public function showLoginForm()
    {
        return view('customer.login');
    }

    /**
     * Customer login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if ($customer && $customer->password === $request->password) {
            
            session(['customer' => $customer]);

            return redirect('/')->with('success', 'Welcome back, ' . $customer->name . '!');
        }

        return back()->with('error', 'Invalid credentials');
    }

     /**
     * Customer logout
     */
     public function logout()
    {
        session()->forget('customer');
        return redirect()->route('customer.login')->with('success', 'Logged out successfully');
    }
}
