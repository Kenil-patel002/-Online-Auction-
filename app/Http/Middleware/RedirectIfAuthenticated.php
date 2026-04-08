<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {

                // ✅ Admin guard
                if ($guard === 'admin') {
                    return redirect()->route('admin.dashboard');
                }

                // ✅ User guard
                return redirect()->route('user.dashboard');
            }
        }

        return $next($request);
    }
}
