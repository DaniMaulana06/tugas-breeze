<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user login dan is_admin = 1
        if (auth()->check() && auth()->user()->is_admin == 1) {
            return $next($request);
        }

        // Jika user login tapi bukan admin
        if (Auth::check()) {
            // Logout user dulu
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Redirect ke login dengan pesan error
            return redirect()->route('login')->withErrors([
                'email' => 'Anda tidak memiliki akses ke halaman ini. Silakan login dengan akun admin.',
            ]);
        }

        // Jika belum login sama sekali, redirect ke login
        return redirect()->route('login');
    }
}