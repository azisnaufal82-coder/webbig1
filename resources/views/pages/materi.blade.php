@extends('layouts.app', ['title' => 'Materi Geospasial'])

@section('content')
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
  <div>
    <h1 class="text-3xl sm:text-4xl font-black text-slate-900">Materi Geospasial</h1>
    <p class="text-slate-500 mt-2">{{ $materis->count() }} bab, dari dasar geospasial sampai penerapannya sehari-hari.</p>
  </div>
  <form method="GET" action="{{ route('materi.index') }}" class="flex gap-2 w-full md:w-96">
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari materi, mis. koordinat…"
           class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
    <button class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700">Cari</button>
  </form>
</div>

@if($q !== '')
  <div class="mb-6 rounded-2xl bg-blue-50 border border-blue-100 px-5 py-3 text-sm text-blue-800 flex flex-wrap items-center justify-between gap-2">
    <span>Hasil pencarian <b>"{{ $q }}"</b>: {{ $materis->count() }} materi</span>
    <a href="{{ route('materi.index') }}" class="font-bold hover:underline">Tampilkan semua</a>
  </div>
@endif

@if($materis->isEmpty())
  <div class="rounded-3xl border border-slate-100 bg-white p-12 text-center shadow-sm">
    <div class="text-5xl mb-4">🗺️</div>
    <h2 class="text-2xl font-black text-slate-900">{{ $q !== '' ? 'Materi tidak ditemukan' : 'Belum ada materi' }}</h2>
    <p class="text-slate-500 mt-2 mb-6">{{ $q !== '' ? 'Coba kata kunci lain.' : 'Materi akan segera ditambahkan.' }}</p>
    <a href="{{ route('quiz.intro') }}" class="inline-flex px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700">Coba Kuis</a>
  </div>
@else
  <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($materis as $i => $m)
      <a href="{{ route('materi.detail', $m) }}" class="group rounded-3xl border border-slate-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-blue-200 transition flex flex-col">
        <div class="flex items-center gap-2 text-xs font-bold mb-4">
          <span class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">{{ $i + 1 }}</span>
          <span class="text-blue-700">{{ $m->kategori }}</span>
        </div>
        <h2 class="text-lg font-black text-slate-900 leading-snug group-hover:text-blue-700 transition">{{ $m->judul }}</h2>
        <p class="text-sm text-slate-500 mt-2 line-clamp-3 flex-1">{{ $m->ringkasan }}</p>
        <div class="mt-5 flex items-center justify-between text-xs text-slate-400 font-semibold">
          <span>± {{ $m->waktuBaca() }} menit baca</span>
          <span class="text-blue-600 group-hover:translate-x-1 transition">Baca →</span>
        </div>
      </a>
    @endforeach
  </div>

  <div class="mt-10 rounded-3xl bg-gradient-to-br from-blue-700 to-indigo-800 p-8 sm:p-10 text-white flex flex-col md:flex-row items-center justify-between gap-6">
    <div>
      <h2 class="text-2xl font-black">Sudah selesai membaca?</h2>
      <p class="text-blue-100 mt-1">Uji pemahamanmu lewat kuis dan lihat pembahasan tiap soal.</p>
    </div>
    <a href="{{ route('quiz.intro') }}" class="shrink-0 px-8 py-3.5 rounded-2xl bg-white text-blue-700 font-bold hover:bg-blue-50 transition">Mulai Kuis →</a>
  </div>
@endif
@endsection
