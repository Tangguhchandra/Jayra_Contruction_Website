<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek user login & role admin
        if(auth()->check() && auth()->user()->role === 'admin'){
            return $next($request);
        }

        // Kalau bukan admin → redirect ke homepage
        return redirect('/');
    }
}
