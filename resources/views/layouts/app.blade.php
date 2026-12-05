<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ isset($title) ? $title . ' · ' : '' }}GeoEdu BIG</title>
  <meta name="description" content="GeoEdu BIG — belajar informasi geospasial: materi, peta interaktif, dan kuis evaluasi.">
  <meta property="og:title" content="{{ $title ?? 'GeoEdu BIG' }}">
  <meta property="og:description" content="Belajar informasi geospasial: materi, peta interaktif, dan kuis evaluasi.">
  <meta property="og:image" content="{{ asset('image/big.jpg') }}">
  <link rel="icon" href="{{ asset('image/big.jpg') }}">

  @vite(['resources/css/app.css','resources/js/app.js'])
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  @stack('head')
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

<header class="bg-blue-800 text-white shadow-md sticky top-0 z-[1000]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-4">
    <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
      <img src="{{ asset('image/big.jpg') }}" alt="Logo GeoEdu BIG"
           class="w-10 h-10 object-cover rounded-lg border-2 border-white/20 group-hover:border-white/50 transition-all shadow-sm">
      <span class="font-black text-xl tracking-tight">GeoEdu BIG</span>
    </a>

    @php
      $menu = [
        ['home', 'Beranda', 'home'],
        ['materi.index', 'Materi', 'materi.*'],
        ['peta', 'Peta', 'peta'],
        ['quiz.intro', 'Kuis', 'quiz.*'],
        ['feedback.index', 'Feedback', 'feedback.*'],
      ];
    @endphp

    <nav class="hidden md:flex gap-1 ml-6 text-sm font-semibold">
      @foreach($menu as [$rute, $label, $pola])
        <a href="{{ route($rute) }}"
           class="px-3 py-2 rounded-lg transition-colors {{ request()->routeIs($pola) ? 'bg-white/15 text-white' : 'text-blue-100 hover:text-white hover:bg-white/10' }}">{{ $label }}</a>
      @endforeach
    </nav>

    <div class="ml-auto hidden md:flex items-center gap-3">
      @auth
        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition-all border border-white/10">Panel Admin</a>
        @else
          <span class="text-sm text-blue-100">Halo, <b class="text-white">{{ auth()->user()->sapaan() }}</b></span>
        @endif
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-sm font-bold px-4 py-2 rounded-xl bg-white text-blue-800 hover:bg-slate-100 transition-all">Keluar</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="text-sm font-bold px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition-all">Masuk</a>
        <a href="{{ route('register') }}" class="text-sm font-bold px-4 py-2 rounded-xl bg-white text-blue-800 hover:bg-slate-100 transition-all">Daftar</a>
      @endauth
    </div>

    {{-- Tombol menu HP --}}
    <button type="button" class="md:hidden ml-auto p-2 rounded-lg hover:bg-white/10" aria-label="Buka menu"
            onclick="document.getElementById('menuHp').classList.toggle('hidden')">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
  </div>

  <div id="menuHp" class="hidden md:hidden border-t border-white/10 px-4 pb-4">
    <nav class="flex flex-col py-2 text-sm font-semibold">
      @foreach($menu as [$rute, $label, $pola])
        <a href="{{ route($rute) }}" class="px-3 py-2.5 rounded-lg {{ request()->routeIs($pola) ? 'bg-white/15' : 'text-blue-100' }}">{{ $label }}</a>
      @endforeach
    </nav>
    <div class="flex gap-2">
      @auth
        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center text-sm font-bold px-4 py-2 rounded-xl bg-white/10">Panel Admin</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="flex-1">
          @csrf
          <button class="w-full text-sm font-bold px-4 py-2 rounded-xl bg-white text-blue-800">Keluar</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="flex-1 text-center text-sm font-bold px-4 py-2 rounded-xl bg-white/10">Masuk</a>
        <a href="{{ route('register') }}" class="flex-1 text-center text-sm font-bold px-4 py-2 rounded-xl bg-white text-blue-800">Daftar</a>
      @endauth
    </div>
  </div>
</header>

<main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
  @if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-3">
      <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold flex items-center gap-3">
      <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      {{ session('error') }}
    </div>
  @endif

  @yield('content')
</main>

<footer class="border-t bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 grid gap-6 md:grid-cols-3 text-sm text-slate-500">
    <div>
      <div class="flex items-center gap-2 mb-2">
        <img src="{{ asset('image/big.jpg') }}" alt="" class="w-7 h-7 rounded-md">
        <span class="font-black text-slate-800">GeoEdu BIG</span>
      </div>
      <p>Media belajar informasi geospasial: materi, peta interaktif, dan kuis evaluasi.</p>
    </div>
    <div>
      <div class="font-bold text-slate-800 mb-2">Jelajahi</div>
      <div class="flex flex-wrap gap-x-4 gap-y-1">
        <a href="{{ route('materi.index') }}" class="hover:text-blue-700">Materi</a>
        <a href="{{ route('peta') }}" class="hover:text-blue-700">Peta</a>
        <a href="{{ route('quiz.intro') }}" class="hover:text-blue-700">Kuis</a>
        <a href="{{ route('feedback.index') }}" class="hover:text-blue-700">Kirim Masukan</a>
      </div>
    </div>
    <div class="md:text-right">
      <div>© {{ date('Y') }} GeoEdu BIG</div>
      <div class="text-xs mt-1">Data peta © OpenStreetMap, Esri, OpenTopoMap</div>
    </div>
  </div>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@stack('scripts')
</body>
</html>
