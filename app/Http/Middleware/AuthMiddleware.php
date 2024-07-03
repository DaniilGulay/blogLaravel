<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Controllers\Middleware;


class AuthMiddleware
{
    public function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            return route('login');
        }
    }
}
