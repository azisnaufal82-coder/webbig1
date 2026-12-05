@extends('layouts.app', ['title' => $materi->judul])

@section('content')
<div class="grid gap-8 lg:grid-cols-12 items-start">
  <aside class="lg:col-span-4 lg:sticky lg:top-24 order-2 lg:order-1">
    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
      <h2 class="font-black text-slate-900 mb-3">Daftar Bab</h2>
      <nav class="space-y-1">
        @foreach($semua as $i => $m)
          <a href="{{ route('materi.detail', $m) }}"
             class="flex items-start gap-3 rounded-xl p-2.5 transition {{ $m->id === $materi->id ? 'bg-blue-50 text-blue-800' : 'hover:bg-slate-50 text-slate-700' }}">
            <span class="shrink-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold {{ $m->id === $materi->id ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $i + 1 }}</span>
            <span class="text-sm font-semibold leading-snug">{{ $m->judul }}</span>
          </a>
        @endforeach
      </nav>
      <a href="{{ route('quiz.intro') }}" class="mt-6 block text-center px-5 py-3 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition">Uji pemahaman di Kuis</a>
    </div>
  </aside>

  <article class="lg:col-span-8 order-1 lg:order-2">
    <nav class="text-sm text-slate-500 mb-4">
      <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a> <span class="mx-1">/</span>
      <a href="{{ route('materi.index') }}" class="hover:text-blue-700">Materi</a> <span class="mx-1">/</span>
      <span class="text-slate-700">Bab {{ $nomor }}</span>
    </nav>

    <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-10 shadow-sm">
      <div class="flex flex-wrap items-center gap-2 text-xs font-bold mb-4">
        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 uppercase tracking-widest">Bab {{ $nomor }}</span>
        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700">{{ $materi->kategori }}</span>
        <span class="text-slate-400">± {{ $materi->waktuBaca() }} menit baca</span>
      </div>
      <h1 class="text-3xl sm:text-4xl font-black text-slate-900 leading-tight mb-4">{{ $materi->judul }}</h1>
      <p class="text-lg text-slate-500 mb-8">{{ $materi->ringkasan }}</p>

      <div class="prose prose-lg max-w-none text-slate-700 leading-loose">
        {!! $materi->isi !!}
      </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
      @if($sebelum)
        <a href="{{ route('materi.detail', $sebelum) }}" class="rounded-2xl border bg-white p-5 hover:border-blue-300 transition">
          <div class="text-xs text-slate-400 font-bold">← Sebelumnya</div>
          <div class="font-bold text-slate-800 mt-1">{{ $sebelum->judul }}</div>
        </a>
      @else
        <div></div>
      @endif
      @if($sesudah)
        <a href="{{ route('materi.detail', $sesudah) }}" class="rounded-2xl border bg-white p-5 hover:border-blue-300 transition sm:text-right">
          <div class="text-xs text-slate-400 font-bold">Selanjutnya →</div>
          <div class="font-bold text-slate-800 mt-1">{{ $sesudah->judul }}</div>
        </a>
      @else
        <a href="{{ route('quiz.intro') }}" class="rounded-2xl bg-blue-600 text-white p-5 hover:bg-blue-700 transition sm:text-right">
          <div class="text-xs text-blue-100 font-bold">Semua bab selesai</div>
          <div class="font-bold mt-1">Kerjakan Kuis →</div>
        </a>
      @endif
    </div>
  </article>
</div>
@endsection
