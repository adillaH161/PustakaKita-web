<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            \Log::warning('🔐 User tidak login, redirect ke admin login');
            
            // Redirect ke admin login, bukan user login
            return redirect()->route('admin.login')->with('error', 'Anda harus login terlebih dahulu');
        }

        $user = Auth::user();
        $role = trim($user->role);
        
        \Log::info('✅ IsAdmin middleware check', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_role' => $role,
            'is_admin' => $role === 'admin'
        ]);

        if ($role !== 'admin') {
            \Log::warning('❌ User bukan admin, abort 403', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $role
            ]);
            abort(403, 'Anda tidak memiliki akses ke halaman admin');
        }

        return $next($request);
    }
}
