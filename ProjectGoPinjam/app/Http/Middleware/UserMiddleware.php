<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // cek apakah user login & role = user
        if (Auth::check() && Auth::user()->role === 'user') {
            return $next($request);
        }

        // jika bukan user, redirect ke login
        return redirect()->route('login')->with('error', 'Akses ditolak. Login sebagai User.');
    }
}
