<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role-nya admin
        // Jika role BUKAN admin, lempar kembali ke home user biasa
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('home');
        }

        // Jika lolos, silakan lanjut
        return $next($request);
    }
}