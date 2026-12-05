<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['nullable', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.]+$/', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'username.regex' => 'Username hanya boleh huruf kecil, angka, titik, dan garis bawah.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'] ?: static::usernameDariEmail($data['email']),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        auth()->login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat. Selamat belajar, ' . $user->sapaan() . '!');
    }

    /** budi.santoso@gmail.com → budi.santoso (atau budi.santoso2 jika sudah dipakai). */
    public static function usernameDariEmail(string $email): string
    {
        $dasar = Str::lower(preg_replace('/[^a-z0-9_.]/i', '', Str::before($email, '@')));
        $dasar = Str::limit($dasar !== '' ? $dasar : 'pengguna', 26, '');
        if (strlen($dasar) < 3) {
            $dasar = str_pad($dasar, 3, '0');
        }

        $username = $dasar;
        for ($i = 2; User::where('username', $username)->exists(); $i++) {
            $username = $dasar . $i;
        }

        return $username;
    }
}
