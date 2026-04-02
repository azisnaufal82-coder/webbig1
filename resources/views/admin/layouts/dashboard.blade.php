@extends('admin.layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
<div class="max-w-7xl mx-auto space-y-10">

    {{-- 1. HEADER & GREETING --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                Dashboard <span class="text-blue-600">Overview</span>
            </h2>
            <p class="text-slate-500 font-medium italic">Selamat datang kembali, {{ auth()->user()->username }}.</p>
        </div>
        <div class="hidden md:flex items-center gap-3 bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span class="text-slate-700 font-bold text-sm">{{ now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    {{-- 2. CORE STATS GRID (DOMINAN PUTIH) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Total Quiz --}}
        <div class="group bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:border-blue-500 transition-all duration-300 relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <h3 class="text-slate-400 font-black text-xs uppercase tracking-[0.2em] mb-2">Konten Quiz</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-slate-900">{{ $quizCount ?? '0' }}</span>
                    <span class="text-slate-500 font-bold">Modul</span>
                </div>
            </div>
        </div>

        {{-- Ulasan Masuk --}}
        <div class="group bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:border-emerald-500 transition-all duration-300 relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                <h3 class="text-slate-400 font-black text-xs uppercase tracking-[0.2em] mb-2">Total Ulasan</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-slate-900">{{ $feedbackCount ?? '0' }}</span>
                    <span class="text-slate-500 font-bold">Respon</span>
                </div>
            </div>
        </div>

        {{-- Profile Mini Card (Sekarang Putih & Biru) --}}
        <div class="bg-white p-8 rounded-[2.5rem] border border-blue-100 shadow-lg shadow-blue-500/5 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
            <div class="relative z-10 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-blue-200">
                        {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                    </div>
                    <span class="px-3 py-1 bg-blue-50 text-[10px] font-black text-blue-600 rounded-lg uppercase tracking-widest border border-blue-100">Administrator</span>
                </div>
                <div>
                    <h4 class="text-slate-900 font-black text-xl truncate">{{ auth()->user()->username }}</h4>
                    <p class="text-slate-400 text-sm truncate font-medium">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. MAIN WORKSPACE GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
       {{-- KIRI: ADMIN WORKSPACE (Local Storage Notes) --}}
        <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col" 
             x-data="{ note: localStorage.getItem('geoEduAdminNote') || '', saved: false }" 
             x-init="$watch('note', value => { 
                localStorage.setItem('geoEduAdminNote', value); 
                saved = true; 
                setTimeout(() => saved = false, 1500); 
             })">
            
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-slate-900 flex items-center gap-3">
                    <div class="w-2 h-6 bg-blue-600 rounded-full"></div>
                    Catatan Pribadi
                </h3>
                
                {{-- Indikator Animasi Auto-Save --}}
                <div class="flex items-center gap-1.5 text-[10px] font-black uppercase tracking-widest transition-colors duration-300"
                     :class="saved ? 'text-emerald-500' : 'text-slate-300'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span x-text="saved ? 'Tersimpan' : 'Auto-Save'"></span>
                </div>
            </div>
            
            <p class="text-xs text-slate-400 mb-6 font-medium leading-relaxed">
                Catatan tersimpan otomatis di browser perangkat ini. Aman, cepat, dan 0% membebani database.
            </p>
            
            <textarea x-model="note" 
                      class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-6 text-slate-700 text-sm font-medium placeholder-slate-300 focus:outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-500/10 transition-all resize-none h-48" 
                      placeholder="Tulis ide soal baru, pengingat, atau evaluasi modul di sini..."></textarea>
        </div>

        {{-- KANAN: QUICK ACTIONS --}}
        <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
            <h3 class="text-xl font-black text-slate-900 mb-8 flex items-center gap-3">
                <div class="w-2 h-6 bg-emerald-500 rounded-full"></div>
                Akses Cepat
            </h3>
            <div class="grid grid-cols-1 gap-4">
                <a href="{{ route('admin.quiz.index') }}" class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl hover:bg-blue-50 group transition-all border border-transparent hover:border-blue-100">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 shadow-sm group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                        <span class="font-bold text-slate-700 group-hover:text-blue-700 transition-colors">Kelola Modul Quiz</span>
                    </div>
                    <svg class="w-5 h-5 text-slate-300 group-hover:text-blue-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>

                <a href="{{ route('admin.feedback.index') }}" class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl hover:bg-emerald-50 group transition-all border border-transparent hover:border-emerald-100">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                        <span class="font-bold text-slate-700 group-hover:text-emerald-700 transition-colors">Lihat Semua Feedback</span>
                    </div>
                    <svg class="w-5 h-5 text-slate-300 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>
@endsection