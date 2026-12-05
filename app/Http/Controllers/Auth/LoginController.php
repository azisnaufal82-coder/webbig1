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
            'login' => ['required', 'string', 'max:150'],   // username atau email
            'password' => ['required', 'string'],
        ]);

        $kolom = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $nilai = $kolom === 'username' ? strtolower(trim($data['login'])) : trim($data['login']);

        if (! Auth::attempt([$kolom => $nilai, 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withErrors(['login' => 'Username/email atau password salah.'])->onlyInput('login');
        }

        $request->session()->regenerate();

        return auth()->user()->is_admin
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
