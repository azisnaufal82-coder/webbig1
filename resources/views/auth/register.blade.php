@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12 bg-slate-50">
    <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 my-8">
        
        {{-- HEADER: LOGO & JUDUL --}}
        <div class="text-center mb-8">
            {{-- BAGIAN INI YANG DISESUAIKAN --}}
            <div class="mb-6 flex justify-center">
                {{-- Mengarah ke public/image/big.jpg --}}
                <img src="{{ asset('image/big.jpg') }}" alt="GeoEdu BIG Logo" 
                     class="w-28 h-auto object-contain rounded-2xl shadow-lg shadow-blue-100 border-4 border-white"
                     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=GeoEdu+BIG&background=2563eb&color=fff&size=128';">
            </div>
            
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buat Akun Baru</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium leading-relaxed">
                Daftar sekarang untuk memulai perjalanan belajar geospasial Anda di GeoEdu BIG.
            </p>
        </div>

        {{-- ERROR MESSAGE (Jika ada input yang salah) --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm flex flex-col gap-2 animate-pulse">
                <div class="flex items-center gap-2 font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Gagal Mendaftar:
                </div>
                <ul class="list-disc list-inside ml-7 font-medium">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required autofocus
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all @error('name') border-red-500 ring-red-500/10 @enderror">
            </div>

            {{-- Username (opsional) --}}
            <div>
                <label for="username" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Username <span class="font-medium text-slate-400">— opsional</span></label>
                <input id="username" name="username" type="text" placeholder="contoh: budi_santoso" value="{{ old('username') }}" autocomplete="username" maxlength="30"
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all @error('username') border-red-500 ring-red-500/10 @enderror">
                <p class="text-xs text-slate-400 mt-1.5 ml-1">Bisa dipakai untuk masuk. Kosongkan untuk dibuatkan otomatis dari email.</p>
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Alamat Email</label>
                <input id="email" name="email" type="email" placeholder="nama@email.com" value="{{ old('email') }}" required
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all @error('email') border-red-500 ring-red-500/10 @enderror">
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Password Baru</label>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter, huruf & angka" required autocomplete="new-password"
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all @error('password') border-red-500 ring-red-500/10 @enderror">
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Ulangi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ketik ulang password tadi" required
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all">
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg px-5 py-4 rounded-xl shadow-xl shadow-blue-600/30 transition-all hover:-translate-y-1 hover:shadow-blue-700/40 mt-6 active:scale-[0.98]">
                Daftar Akun Sekarang
            </button>
        </form>

        {{-- FOOTER: LINK KE LOGIN --}}
        <div class="mt-8 text-center border-t border-slate-100 pt-6">
            <p class="text-sm text-slate-500 font-medium">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 font-black hover:text-blue-800 transition-colors ml-1 hover:underline">
                    Login di sini
                </a>
            </p>
        </div>

    </div>
</div>
@endsection