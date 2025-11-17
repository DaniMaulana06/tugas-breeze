<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek kredensial
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Cek apakah user adalah admin
            if ($user->is_admin == 1 || $user->is_admin === true) {
                $request->session()->regenerate();
                return redirect()->intended('dashboard');
            } else {
                // Logout user yang bukan admin
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                // Redirect kembali ke login dengan error
                return redirect()->route('login')->withErrors([
                    'email' => 'Anda tidak memiliki akses ke sistem ini.',
                ])->withInput($request->only('email'));
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('login')->with('success', 'You have been logged out.');
    }
}