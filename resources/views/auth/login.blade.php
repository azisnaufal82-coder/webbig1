@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12 bg-slate-50">
    <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 my-8">
        
        {{-- HEADER: LOGO & JUDUL --}}
        <div class="text-center mb-8">
            <div class="mb-6 flex justify-center">
                {{-- Mengarah ke public/image/big.jpg --}}
                <img src="{{ asset('image/big.jpg') }}" alt="GeoEdu BIG Logo" 
                     class="w-28 h-auto object-contain rounded-2xl shadow-lg shadow-blue-100 border-4 border-white"
                     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=GeoEdu+BIG&background=2563eb&color=fff&size=128';">
            </div>
            
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Selamat Datang</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium leading-relaxed">
                Silakan masuk ke akun Anda untuk melanjutkan akses ke materi dan evaluasi quiz.
            </p>
        </div>

        {{-- ERROR MESSAGE --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm flex items-center gap-3 animate-pulse font-bold">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- FORM LOGIN --}}
        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            {{-- Input Login (Email) --}}
            <div>
                <label for="login" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Username atau Email</label>
                <input id="login" name="login" type="text" placeholder="username atau nama@email.com" autocomplete="username" value="{{ old('login') }}" required autofocus
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all">
            </div>

            {{-- Input Password --}}
            <div>
                <div class="flex justify-between items-center mb-2 ml-1">
                    <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                </div>
                <input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password"
                       class="w-full border border-slate-200 bg-slate-50/50 px-5 py-3.5 rounded-xl text-sm text-slate-900 font-medium placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600 ml-1">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya
            </label>

            {{-- Tombol Login --}}
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg px-5 py-4 rounded-xl shadow-xl shadow-blue-600/30 transition-all hover:-translate-y-1 hover:shadow-blue-700/40 mt-6 active:scale-[0.98]">
                Masuk Sekarang
            </button>
        </form>

        {{-- FOOTER: LINK KE REGISTER --}}
        <div class="mt-8 text-center border-t border-slate-100 pt-6">
            <p class="text-sm text-slate-500 font-medium">
                Belum memiliki akun? 
                <a href="{{ route('register') }}" class="text-blue-600 font-black hover:text-blue-800 transition-colors ml-1 hover:underline">
                    Daftar di sini
                </a>
            </p>
        </div>

    </div>
</div>
@endsection