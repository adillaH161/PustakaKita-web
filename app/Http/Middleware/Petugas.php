<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Petugas
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('petugas.login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Check if user role is 'petugas'
        if (Auth::user()->role !== 'petugas') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        return $next($request);
    }
}
