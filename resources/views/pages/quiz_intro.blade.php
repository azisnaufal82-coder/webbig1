@extends('layouts.app', ['title' => 'Quiz'])

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

  <div class="rounded-3xl border bg-white p-8">
    <div class="inline-flex items-center gap-2 rounded-full border bg-blue-50 px-3 py-1 text-sm text-blue-800">
      <span class="font-semibold">Quiz</span>
      <span class="text-slate-500">•</span>
      <span class="text-slate-700">Geospasial & BIG</span>
    </div>

    <h1 class="mt-4 text-3xl font-extrabold text-slate-900">Uji Pemahaman Geospasial</h1>
    <p class="mt-2 text-slate-600 leading-relaxed">
      Quiz ini berisi pertanyaan seputar Informasi Geospasial, peta, koordinat, SIG, dan peran BIG.
      Cocok untuk evaluasi setelah membaca materi.
    </p>

    <div class="mt-6 grid gap-4 md:grid-cols-3">
      <div class="rounded-2xl border bg-slate-50 p-4">
        <div class="text-sm text-slate-600">Jumlah soal</div>
        <div class="text-2xl font-extrabold text-blue-700">25</div>
      </div>
      <div class="rounded-2xl border bg-slate-50 p-4">
        <div class="text-sm text-slate-600">Mode</div>
        <div class="text-2xl font-extrabold text-blue-700">1 per 1</div>
      </div>
      <div class="rounded-2xl border bg-slate-50 p-4">
        <div class="text-sm text-slate-600">Hasil</div>
        <div class="text-2xl font-extrabold text-blue-700">Nilai</div>
      </div>
    </div>

    <div class="mt-6 rounded-2xl border bg-white p-5">
      <div class="font-bold text-slate-900">Aturan singkat</div>
      <ul class="mt-2 list-disc pl-6 text-slate-600 space-y-1">
        <li>Setiap soal harus dipilih jawabannya.</li>
        <li>Kamu bisa kembali ke soal sebelumnya.</li>
        <li>Di akhir kamu akan mendapat benar/salah dan nilai (0–100).</li>
      </ul>
    </div>

    @auth
    {{-- Jika user SUDAH login: Langsung masuk ke halaman soal --}}
    <a href="{{ route('quiz.start') }}" class="inline-flex justify-center items-center rounded-xl bg-blue-600 px-8 py-3.5 font-bold text-white hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 hover:-translate-y-1">
        Mulai Quiz &rarr;
    </a>
@else
    {{-- Jika user BELUM login: Tombol untuk memicu Modal --}}
    <button onclick="document.getElementById('loginModal').classList.remove('hidden');" class="inline-flex justify-center items-center rounded-xl bg-blue-600 px-8 py-3.5 font-bold text-white hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 hover:-translate-y-1">
        Mulai Quiz &rarr;
    </button>

    {{-- MODAL POP-UP (Awalnya disembunyikan dengan class 'hidden') --}}
    <div id="loginModal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
        {{-- Background Gelap (Backdrop) --}}
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="document.getElementById('loginModal').classList.add('hidden');"></div>

        {{-- Kotak Modal --}}
        <div class="relative bg-white rounded-[2rem] p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all text-center animate-modal-pop">
            {{-- Ikon Gembok --}}
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>

            <h3 class="text-2xl font-black text-slate-900 mb-2">Akses Terkunci</h3>
            <p class="text-slate-500 text-sm mb-8 leading-relaxed">
                Silakan login atau buat akun baru terlebih dahulu untuk mulai mengerjakan evaluasi Quiz.
            </p>

            <div class="flex flex-col gap-3">
                {{-- Tombol Login --}}
                <a href="{{ route('login') }}" class="w-full py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all shadow-md shadow-blue-200">
                    Login Sekarang
                </a>
                {{-- Tombol Batal / Tutup Modal --}}
                <button onclick="document.getElementById('loginModal').classList.add('hidden');" class="w-full py-3.5 bg-slate-50 text-slate-600 font-bold rounded-xl hover:bg-slate-100 transition-all">
                    Nanti Saja
                </button>
            </div>
        </div>
    </div>

    {{-- CSS Khusus untuk Animasi Mulus --}}
    <style>
        @keyframes modalPop {
            0% { opacity: 0; transform: translateY(20px) scale(0.95); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-modal-pop {
            animation: modalPop 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
@endauth
      <a href="/materi"
         class="inline-flex items-center justify-center rounded-2xl border bg-white px-6 py-3 font-semibold hover:bg-slate-50 transition">
        Baca Materi Dulu
      </a>
    </div>

    <p class="mt-4 text-xs text-slate-500">
      * Total soal aktif di database saat ini: {{ $total }} (quiz akan ambil maksimal 25 soal).
    </p>
  </div>

</div>
@endsection
