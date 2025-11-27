<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('petugas')->check()) {
            return redirect()->route('login')
                ->with('error', 'Anda harus login terlebih dahulu');
        }

        // Pastikan session petugas_id ada
        if (!session()->has('petugas_id')) {
            Auth::guard('petugas')->logout();
            return redirect()->route('login')
                ->with('error', 'Sesi tidak valid, silakan login kembali');
        }

        return $next($request);
    }
}
