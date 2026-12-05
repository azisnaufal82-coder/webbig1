<!doctype html>
<html lang="id" x-data="{ sidebarOpen: true }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} · Admin GeoEdu BIG</title>
    <link rel="icon" href="{{ asset('image/big.jpg') }}">

    @vite(['resources/css/app.css','resources/js/app.js'])
    {{-- Alpine.js wajib untuk fungsi buka-tutup --}}
    <script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        /* Transisi halus untuk sidebar */
        .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">
    <div class="min-h-screen flex">

        {{-- SIDEBAR (Putih, Bersih, Bisa Buka-Tutup) --}}
        <aside 
            :class="sidebarOpen ? 'w-64' : 'w-20'" 
            class="sidebar-transition bg-white border-r border-slate-200 hidden md:flex flex-col fixed inset-y-0 z-50">
            
            {{-- HEADER SIDEBAR: LOGO DISESUAIKAN --}}
            <div class="p-5 border-b border-slate-100 h-[73px] flex items-center overflow-hidden">
                <div class="flex items-center gap-3 truncate">
                    {{-- Logo Utama --}}
                    <img src="{{ asset('image/big.jpg') }}" alt="Logo" 
                         class="w-10 h-10 object-cover rounded-xl shadow-sm border border-slate-200 flex-shrink-0 transition-transform duration-300"
                         :class="!sidebarOpen && 'scale-90'">
                    
                    {{-- Nama Brand --}}
                    <div x-show="sidebarOpen" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 -translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         class="font-black text-lg text-slate-900 truncate tracking-tight">
                        GeoEdu BIG
                    </div>
                </div>
            </div>

            {{-- NAVIGASI --}}
            <nav class="p-3 space-y-1 flex-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span x-show="sidebarOpen" x-transition>Dashboard</span>
                </a>
                
                <a href="{{ route('admin.materi.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.materi.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span x-show="sidebarOpen" x-transition>Manajemen Materi</span>
                </a>

                <a href="{{ route('admin.quiz.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.quiz.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span x-show="sidebarOpen" x-transition>Manajemen Quiz</span>
                </a>
                
                <a href="{{ route('admin.feedback.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.feedback.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span x-show="sidebarOpen" x-transition>Manajemen Feedback</span>
                </a>
            </nav>

            {{-- Tombol Toggle di Bawah --}}
            <div class="p-3 border-t border-slate-100">
                <button @click="sidebarOpen = !sidebarOpen" class="w-full flex items-center justify-center py-2.5 rounded-xl bg-slate-50 text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition-all">
                    <svg :class="sidebarOpen ? '' : 'rotate-180'" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
                </button>
            </div>
        </aside>

        {{-- MAIN AREA --}}
        <main :class="sidebarOpen ? 'md:pl-64' : 'md:pl-20'" class="sidebar-transition flex-1">
            
            {{-- TOPBAR --}}
            <header class="bg-white/80 backdrop-blur-md border-b sticky 
            top-0 z-40">
                <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                    <div>
                        <div class="font-bold text-slate-900 tracking-tight">{{ $title ?? 'Dashboard' }}</div>
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Admin Panel Control</div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="text-sm font-bold text-slate-900">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="text-[10px] text-blue-600 font-bold uppercase">Administrator</span>
                        </div>

                        <div class="h-8 w-[1px] bg-slate-200 mx-1"></div>

                        <a href="{{ route('home') }}"
                           class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            Lihat Situs
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition-all">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <nav class="md:hidden flex gap-2 overflow-x-auto px-4 py-3 bg-white border-b text-sm font-semibold">
                @foreach([['admin.dashboard','Dashboard','admin.dashboard'],['admin.materi.index','Materi','admin.materi.*'],['admin.quiz.index','Soal','admin.quiz.*'],['admin.feedback.index','Feedback','admin.feedback.*']] as [$r,$l,$pola])
                    <a href="{{ route($r) }}" class="shrink-0 px-3 py-1.5 rounded-lg {{ request()->routeIs($pola) ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $l }}</a>
                @endforeach
            </nav>

            {{-- CONTENT --}}
            <div class="max-w-7xl mx-auto px-6 py-8">
                {{-- Alert Success --}}
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-100 text-green-700 text-sm flex items-center gap-3 animate-fade-in-down">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Alert Error --}}
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-700 text-sm flex items-center gap-3 animate-fade-in-down">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any() && ! request()->routeIs('admin.quiz.create', 'admin.quiz.edit', 'admin.materi.create', 'admin.materi.edit'))
                    <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-700 text-sm font-semibold">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </div>
        </main>

    </div>
</body>
</html>