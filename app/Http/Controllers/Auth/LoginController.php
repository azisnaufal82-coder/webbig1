<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'login' => ['required','string'],   // username/email
            'password' => ['required','string'],
        ]);

        $login = $data['login'];
        $pass  = $data['password'];

        $ok = Auth::attempt(['email' => $login, 'password' => $pass])
           || Auth::attempt(['username' => $login, 'password' => $pass]);

        if (!$ok) {
            return back()->withErrors(['login' => 'Username/Email atau password salah.'])
                ->onlyInput('login');
        }

        $request->session()->regenerate();

        return auth()->user()->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
