<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin_Register;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminRegister extends Controller
{
    // Show admin login page
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    // Admin login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid email or password');
    }

    // Show admin register page
    public function showRegister()
    {
        return view('admin.auth.register');
    }

    // Admin register
    public function register(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:admin_register,email',
            'password' => 'required|min:6',
        ]);

        Admin_Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.login')
            ->with('success', 'Admin registered successfully');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
