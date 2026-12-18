<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (!User::where('role', 'admin')->exists()) {
            User::updateOrCreate(
                ['email' => 'admin@tms.web.id'],
                [
                    'name' => 'Admin Media TMS',
                    'role' => 'admin',
                    'password' => Hash::make('password'),
                ]
            );
        }

        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('media.admin.index')
                : redirect()->route('media.home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return Auth::user()->role === 'admin'
                ? redirect()->route('media.admin.index')
                : redirect()->route('media.home');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('media.home');
    }
}
