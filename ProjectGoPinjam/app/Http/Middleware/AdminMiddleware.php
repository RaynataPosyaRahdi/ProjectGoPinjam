<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // cek apakah user login & role = admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // jika bukan admin, redirect ke login
        return redirect()->route('login')->with('error', 'Akses ditolak. Login sebagai Admin.');
    }
}
