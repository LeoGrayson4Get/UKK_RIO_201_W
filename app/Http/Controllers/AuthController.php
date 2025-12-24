<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function login(Request $request) 
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255'
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();

            return match ($user->role) {
                'Admin' => redirect()->route('admin.dashboard'),
                'Owner' => redirect()->route('owner.dashboard'),
                default => abort(403), // Role tidak dikenali
            };
        } 

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('customer.dashboard');
        }    

        return back()->withErrors(['username' => 'Invalid username or password.']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255|confirmed',
            'address' => 'required|string|max:1048',
        ]);

        Customer::create([
            'customer_name' => $request->customer_name,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'address' => $request->address,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful, please login.');
    }

    public function logout(Request $request) 
    {
        Auth::guard('web')->logout();
        return redirect('/');
    }

    public function logoutCustomer(Request $request) 
    {
        Auth::guard('customer')->logout();
        return redirect('/');
    }
}
