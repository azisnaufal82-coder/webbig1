<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ $title ?? 'GeoEdu BIG' }}</title>

  {{-- Vite --}}
  @vite(['resources/css/app.css','resources/js/app.js'])

  {{-- Leaflet CSS --}}
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

  {{-- optional extra head per page --}}
  @stack('head')
</head>

<body class="bg-slate-50 text-slate-800">

<header class="bg-blue-800 text-white shadow-md">
  <div class="max-w-7xl mx-auto px-6 py-3 flex items-center">

    {{-- Logo dan Nama Brand --}}
    <a href="/" class="flex items-center gap-3 group transition-all">
      {{-- Foto disesuaikan ke public/image/big.jpg --}}
      <img src="{{ asset('image/big.jpg') }}" alt="Logo" 
           class="w-10 h-10 object-cover rounded-lg border-2 border-white/20 group-hover:border-white/50 transition-all shadow-sm">
      
      <span class="font-black text-xl tracking-tight">GeoEdu BIG</span>
    </a>

    {{-- Menu utama --}}
    <nav class="flex gap-6 ml-10 text-sm font-semibold">
      <a href="/" class="text-blue-100 hover:text-white transition-colors">Beranda</a>
      <a href="/materi" class="text-blue-100 hover:text-white transition-colors">Materi</a>
      <a href="/peta" class="text-blue-100 hover:text-white transition-colors">Peta</a>
      <a href="/quiz" class="text-blue-100 hover:text-white transition-colors">Quiz</a>
      <a href="/feedback" class="text-blue-100 hover:text-white transition-colors">Feedback</a>
    </nav>

    {{-- AUTH MENU --}}
    <div class="ml-auto flex items-center gap-3">

      @auth
        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}"
             class="text-sm font-bold px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition-all border border-white/10">
            Dashboard Admin
          </a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button
            class="text-sm font-bold px-4 py-2 rounded-xl bg-white text-blue-800 hover:bg-slate-100 transition-all shadow-lg shadow-blue-900/20">
            Logout
          </button>
        </form>

      @else

        <a href="{{ route('login') }}"
           class="text-sm font-bold px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition-all">
          Login
        </a>

        <a href="{{ route('register') }}"
           class="text-sm font-bold px-4 py-2 rounded-xl bg-white text-blue-800 hover:bg-slate-100 transition-all shadow-lg shadow-blue-900/20">
          Register
        </a>

      @endauth

    </div>

  </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-10">
  @yield('content')
</main>

<footer class="border-t py-8 text-center text-sm text-slate-500 bg-white">
  <div class="mb-2">
      <img src="{{ asset('image/big.jpg') }}" alt="Logo" class="w-8 h-8 mx-auto grayscale opacity-50 mb-3">
  </div>
  © {{ date('Y') }} GeoEdu BIG — Project Akhir
</footer>

{{-- Leaflet JS (HARUS di bawah) --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

{{-- per page scripts --}}
@stack('scripts')

</body>
</html>