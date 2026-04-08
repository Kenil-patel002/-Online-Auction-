<?php

namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;

use App\Models\URegister;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function showRegister(){
        return view('front.auth.register');
    }
    public function register(Request $request){ 
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:u_register|max:255',
            'password'=>'required|min:6|max:255',

        ]);

        $user = URegister::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),

            
        ]);
            Auth::guard('web')->login($user);
            
            return redirect()->route('home');
    }

    public function showLogin() { 
        return view('front.auth.login');
     }

     public function login(Request $request) { 
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials',
        ]);
    
     }

   public function logout()
{
    Auth::guard('web')->logout();

    return redirect('/login');
}
        

public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::broker('users')->reset(
        $request->only('email','password','password_confirmation','token'),
        function ($user, $password) {
            $user->password = Hash::make($password);
            $user->setRememberToken(Str::random(60));
            $user->save();
        }
    );

    if ($status === Password::PASSWORD_RESET) {
        return redirect()->route('login')->with('success','Password reset successfully');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}


}
