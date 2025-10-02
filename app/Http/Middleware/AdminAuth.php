<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
class AdminAuth
{
   public function handle(Request $request, Closure $next)
    {
        // If user is not logged in, redirect to login page
        if (!Auth::check()) {
            return redirect('/');
        }

        return $next($request);
    }
}
