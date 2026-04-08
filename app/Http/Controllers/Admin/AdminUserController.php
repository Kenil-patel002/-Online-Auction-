<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\URegister;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = URegister::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function activeUsers()
    {
        $users = URegister::where('status', 1)->latest()->get();
        return view('admin.users.active', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:u_register,email',
        'password' => 'required|min:6',
    ]);

    URegister::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'status' => 1
    ]);

    return redirect()->route('admin.users.index')
        ->with('success', 'User created successfully');
}
}