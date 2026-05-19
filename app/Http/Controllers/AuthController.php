<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Login səhifəsini göstərir
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    // Giriş sorğusunu emal edir
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            // Giriş uğurludursa, rola uyğun yönləndir
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        // Giriş uğursuzdursa, xəta mesajı qaytar
        return back()->withErrors([
            'email' => 'Daxil etdiyiniz məlumatlar yanlışdır.',
        ])->onlyInput('email');
    }

    // Sistemdən çıxış (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sistemdən uğurla çıxdınız.');
    }

    // Rola görə istifadəçini müvafiq panelə göndərən köməkçi metod
    private function redirectBasedOnRole($role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kitchen' => redirect()->route('kitchen.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }
}