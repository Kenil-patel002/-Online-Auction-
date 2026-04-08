<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    public function showResetForm($token)
    {
        return view('front.auth.reset-password', compact('token'));
    }

    public function reset(Request $request)
    {
        return redirect()->route('login')->with('success','Password reset successful');
    }
}