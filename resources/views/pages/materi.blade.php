@extends('layouts.app', ['title' => 'Materi Geospasial'])

@section('content')
  {{-- CEK APAKAH MATERI ADA ATAU KOSONG --}}
  @if(isset($materis) && count($materis) > 0)
      
      {{-- GRID KONTEN UTAMA (Langsung mulai dari sini) --}}
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid gap-8 lg:grid-cols-12 items-start relative">
        
        {{-- SIDEBAR KIRI (Daftar Isi) --}}
        <aside class="lg:col-span-4 sticky top-8">
          <div class="rounded-[2rem] border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-2">
              <h2 class="font-black text-slate-900 text-lg flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Daftar Bab
              </h2>
            </div>

            <div class="space-y-2 max-h-[60vh] overflow-y-auto pr-2 custom-scrollbar">
                @foreach($materis as $index => $m)
                  <a href="#materi-{{ $m->id }}" class="flex items-start rounded-2xl p-3 hover:bg-blue-50 transition-all group border border-transparent hover:border-blue-100">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 text-slate-500 font-bold flex items-center justify-center mr-3 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                      {{ $index + 1 }}
                    </div>
                    <div>
                      <div class="font-bold text-slate-700 group-hover:text-blue-700 transition-colors text-sm leading-snug">{{ $m->judul }}</div>
                      <div class="text-[10px] text-slate-400 mt-1 uppercase tracking-wider font-bold">
                        {{ $m->kategori }}
                      </div>
                    </div>
                  </a>
                @endforeach
            </div>

            <div class="mt-8 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-50 border border-blue-100 p-6 relative overflow-hidden">
                <svg class="absolute -bottom-4 -right-4 w-24 h-24 text-blue-200 opacity-50" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                <div class="relative z-10">
                  <h4 class="font-black text-blue-900 mb-2">Praktek Langsung!</h4>
                  <p class="text-sm text-blue-800 mb-5 leading-relaxed">Teori paling seru jika langsung dipraktikkan. Coba buka laboratorium peta interaktif kami.</p>
                  <a href="/peta" class="inline-block px-5 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition shadow-sm w-full text-center">Buka Peta GeoEdu</a>
                </div>
            </div>
          </div>
        </aside>

        {{-- ARTIKEL UTAMA DI KANAN --}}
        <article class="lg:col-span-8 space-y-8">
            
            {{-- INDIKATOR PENCARIAN (Jika Ada yang cari lewat navbar global) --}}
            @if(request()->has('q') && request('q') != '')
              <div class="rounded-2xl bg-blue-50 border border-blue-100 p-5 flex flex-col sm:flex-row items-center justify-between shadow-sm">
                <div class="text-blue-800 text-sm sm:text-base font-medium mb-3 sm:mb-0">
                  Hasil pencarian untuk: <span class="font-black text-blue-900">"{{ request('q') }}"</span>
                </div>
                <div class="px-4 py-1.5 bg-white rounded-lg text-sm font-bold text-blue-600 shadow-sm border border-blue-50">
                  {{ count($materis) }} Ditemukan
                </div>
              </div>
            @endif

            @foreach($materis as $index => $m)
            <div id="materi-{{ $m->id }}" class="rounded-[2rem] border border-slate-100 bg-white p-8 md:p-12 scroll-mt-10 shadow-sm hover:shadow-md transition-shadow duration-300">
              
              <div class="flex items-center mb-6">
                  <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 text-xs font-black uppercase tracking-widest">
                    Bab {{ $index + 1 }}
                  </span>
                  <span class="mx-3 text-slate-300">•</span>
                  <span class="text-sm font-bold text-blue-600">{{ $m->kategori }}</span>
              </div>
              
              <h2 class="text-3xl md:text-4xl font-black text-slate-900 leading-tight mb-8">
                {{ $m->judul }}
              </h2>
              
              <div class="text-slate-600 leading-loose prose prose-lg prose-blue max-w-none prose-p:text-slate-600 prose-headings:text-slate-900 prose-h3:text-2xl prose-h3:font-bold prose-h3:mt-10 prose-h3:mb-4 prose-a:text-blue-600 prose-strong:text-slate-800 prose-li:mb-2 prose-blockquote:border-l-4 prose-blockquote:border-blue-500 prose-blockquote:bg-blue-50 prose-blockquote:p-4 prose-blockquote:rounded-r-xl prose-blockquote:not-italic prose-blockquote:text-slate-700">
                {!! $m->isi !!}
              </div>
              
            </div>
            @endforeach

          {{-- CTA BAWAH (Penutup Artikel) --}}
          <div class="rounded-[2rem] bg-gradient-to-br from-blue-700 to-indigo-800 p-8 md:p-12 text-white shadow-xl relative overflow-hidden mt-10">
            <svg class="absolute -top-10 -right-10 w-64 h-64 text-white opacity-10 transform rotate-45" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 3.83L18.17 19H5.83L12 5.83z"/></svg>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
              <div class="max-w-xl text-center md:text-left">
                <h2 class="text-3xl font-black mb-3">Selesai membaca?</h2>
                <p class="text-blue-100 text-lg leading-relaxed">
                  Buktikan pemahaman Anda! Kerjakan kuis interaktif kami dan lihat sejauh mana Anda menguasai materi Geospasial.
                </p>
              </div>
              <div class="flex-shrink-0 w-full md:w-auto">
                <a href="/quiz" class="flex justify-center items-center w-full rounded-2xl bg-white px-8 py-4 font-bold text-blue-700 hover:bg-blue-50 hover:scale-105 transition-all shadow-lg whitespace-nowrap">
                  Mulai Kuis Sekarang
                  <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
              </div>
            </div>
          </div>

        </article>

      </section>

  @else
      {{-- JIKA KOSONG / TIDAK ADA MATERI --}}
      <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-8">
          
          <div class="rounded-[2rem] border border-slate-100 bg-white p-12 md:p-16 text-center shadow-sm">
              <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </div>
              <h2 class="text-3xl font-black text-slate-900">Materi Kosong</h2>
              <p class="text-slate-500 mt-4 mb-8 text-lg">Materi yang Anda cari tidak ditemukan dalam basis data kami.</p>
              <a href="/materi" class="inline-flex px-8 py-4 bg-slate-100 text-slate-700 font-bold rounded-2xl hover:bg-slate-200 transition-colors">
                  Tampilkan Semua Materi
              </a>
          </div>

          <div class="rounded-[2rem] bg-gradient-to-br from-blue-700 to-indigo-800 p-8 md:p-12 text-white text-center shadow-lg relative overflow-hidden">
            <svg class="absolute top-0 left-0 w-full h-full text-blue-600 opacity-20 pointer-events-none" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon points="0,100 100,0 100,100"/></svg>
            <div class="relative z-10">
              <span class="inline-block px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white text-xs font-bold uppercase tracking-widest rounded-full mb-6">Langkah Alternatif</span>
              <h2 class="text-3xl md:text-4xl font-black mb-4">Tetap ingin uji pemahaman?</h2>
              <p class="text-blue-100 leading-relaxed max-w-xl mx-auto text-lg mb-10">
                Meskipun materi yang dicari tidak ada, Anda tetap bisa menguji pengetahuan dasar geospasial Anda melalui platform kuis interaktif kami.
              </p>
              <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/quiz" class="inline-flex justify-center items-center rounded-2xl bg-white px-8 py-4 font-bold text-blue-700 hover:bg-blue-50 transition-all hover:-translate-y-1 hover:shadow-lg">
                  Mulai Quiz Sekarang
                </a>
              </div>
            </div>
          </div>
      </section>
  @endif

  <style>
      html { scroll-behavior: smooth; }
      .custom-scrollbar::-webkit-scrollbar { width: 6px; }
      .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
      .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
      .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
  </style>
@endsection