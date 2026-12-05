@extends('layouts.app', ['title' => 'Kuis Geospasial'])

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
  <div class="rounded-3xl border bg-white p-6 sm:p-8 shadow-sm">
    <div class="inline-flex items-center gap-2 rounded-full border bg-blue-50 px-3 py-1 text-sm text-blue-800 font-semibold">Kuis • Geospasial & BIG</div>

    <h1 class="mt-4 text-3xl font-black text-slate-900">Uji Pemahaman Geospasial</h1>
    <p class="mt-2 text-slate-600 leading-relaxed">
      Pertanyaan seputar informasi geospasial, peta, koordinat, SIG, dan peran BIG. Cocok untuk evaluasi setelah membaca materi.
    </p>

    <div class="mt-6 grid gap-4 grid-cols-3">
      <div class="rounded-2xl border bg-slate-50 p-4">
        <div class="text-xs sm:text-sm text-slate-600">Jumlah soal</div>
        <div class="text-2xl font-black text-blue-700">{{ $jumlahSoal }}</div>
      </div>
      <div class="rounded-2xl border bg-slate-50 p-4">
        <div class="text-xs sm:text-sm text-slate-600">Mode</div>
        <div class="text-2xl font-black text-blue-700">1 per 1</div>
      </div>
      <div class="rounded-2xl border bg-slate-50 p-4">
        <div class="text-xs sm:text-sm text-slate-600">Nilai terbaikmu</div>
        <div class="text-2xl font-black text-blue-700">{{ $terbaik ?? '–' }}</div>
      </div>
    </div>

    <div class="mt-6 rounded-2xl border bg-white p-5">
      <div class="font-bold text-slate-900">Aturan singkat</div>
      <ul class="mt-2 list-disc pl-6 text-slate-600 space-y-1 text-sm">
        <li>Soal diacak setiap kali kuis dimulai.</li>
        <li>Kamu bisa kembali ke soal sebelumnya sebelum mengirim.</li>
        <li>Soal yang tidak dijawab dihitung salah. Nilai 0–100 beserta pembahasan muncul di akhir.</li>
      </ul>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
      @if($jumlahSoal < 1)
        <span class="inline-flex items-center rounded-xl bg-slate-100 px-8 py-3.5 font-bold text-slate-400">Belum ada soal aktif</span>
      @else
        @auth
          <a href="{{ route('quiz.start') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-8 py-3.5 font-bold text-white hover:bg-blue-700 transition shadow-lg shadow-blue-600/20">Mulai Kuis →</a>
        @else
          <a href="{{ route('login') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-8 py-3.5 font-bold text-white hover:bg-blue-700 transition shadow-lg shadow-blue-600/20">Masuk untuk Mulai →</a>
          <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl border bg-white px-6 py-3.5 font-bold text-slate-700 hover:bg-slate-50 transition">Buat Akun Gratis</a>
        @endauth
      @endif
      <a href="{{ route('materi.index') }}" class="inline-flex items-center rounded-xl border bg-white px-6 py-3.5 font-semibold text-slate-700 hover:bg-slate-50 transition">Baca Materi Dulu</a>
    </div>
  </div>

  @auth
    @if($riwayat->isNotEmpty())
      <div class="rounded-3xl border bg-white p-6 sm:p-8 shadow-sm">
        <h2 class="font-black text-slate-900 mb-4">Riwayat kuismu</h2>
        <div class="divide-y">
          @foreach($riwayat as $r)
            <a href="{{ route('quiz.result', $r) }}" class="flex items-center justify-between py-3 hover:bg-slate-50 -mx-2 px-2 rounded-lg">
              <div>
                <div class="font-semibold text-slate-800">{{ $r->submitted_at->translatedFormat('d M Y, H:i') }}</div>
                <div class="text-xs text-slate-500">{{ $r->benar }} benar dari {{ $r->total }} soal • {{ $r->predikat() }}</div>
              </div>
              <div class="text-2xl font-black {{ $r->nilai >= 70 ? 'text-green-600' : 'text-orange-500' }}">{{ $r->nilai }}</div>
            </a>
          @endforeach
        </div>
      </div>
    @endif
  @endauth
</div>
@endsection
