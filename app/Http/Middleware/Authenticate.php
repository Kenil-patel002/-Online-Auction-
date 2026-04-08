<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {

            // Admin guard
            if ($request->is('admin/*')) {
                return route('admin.login');
            }

            // User guard
            return route('user.login');
        }
    }
}
