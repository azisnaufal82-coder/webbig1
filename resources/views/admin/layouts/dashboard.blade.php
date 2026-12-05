@extends('admin.layouts.app', ['title' => 'Dashboard'])

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Dashboard <span class="text-blue-600">Ringkasan</span></h2>
            <p class="text-slate-500 font-medium">Selamat datang kembali, {{ auth()->user()->sapaan() }}.</p>
        </div>
        <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100 text-sm font-bold text-slate-700">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    @php
        $kartu = [
            ['Pelajar terdaftar', $stats['pelajar'], '+' . $stats['pelajar_baru'] . ' dalam 30 hari', 'blue'],
            ['Kuis dikerjakan', $stats['kuis'], 'Rata-rata nilai ' . $stats['rata_nilai'], 'emerald'],
            ['Soal aktif', $stats['soal_aktif'], 'dari ' . $stats['soal'] . ' soal • ' . $stats['materi'] . ' materi', 'indigo'],
            ['Feedback masuk', $stats['feedback'], $stats['rating'] ? 'Rating rata-rata ' . $stats['rating'] . ' / 5' : 'Belum ada rating', 'amber'],
        ];
        $warna = ['blue' => 'bg-blue-50 text-blue-700', 'emerald' => 'bg-emerald-50 text-emerald-700', 'indigo' => 'bg-indigo-50 text-indigo-700', 'amber' => 'bg-amber-50 text-amber-700'];
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach($kartu as [$label, $angka, $ket, $w])
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <div class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider {{ $warna[$w] }}">{{ $label }}</div>
                <div class="mt-3 text-4xl font-black text-slate-900">{{ number_format($angka) }}</div>
                <div class="mt-1 text-sm text-slate-500 font-medium">{{ $ket }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-1 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="font-black text-slate-900">Kuis 7 hari terakhir</h3>
            @php $maks = max(1, $harian->max()); @endphp
            <div class="mt-6 flex items-end justify-between gap-2 h-40">
                @foreach($harian as $tgl => $n)
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                        <div class="text-xs font-bold text-slate-500">{{ $n }}</div>
                        <div class="w-full rounded-t-lg bg-blue-500/80" style="height: {{ max(4, round($n / $maks * 100)) }}%"></div>
                        <div class="text-[10px] font-semibold text-slate-400">{{ \Illuminate\Support\Carbon::parse($tgl)->translatedFormat('D') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-slate-900">Hasil kuis terbaru</h3>
            </div>
            @if($kuisTerbaru->isEmpty())
                <p class="mt-6 text-sm text-slate-500">Belum ada pelajar yang menyelesaikan kuis.</p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-slate-400 text-xs uppercase tracking-wider">
                            <tr><th class="py-2">Pelajar</th><th>Waktu</th><th class="text-center">Benar</th><th class="text-right">Nilai</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($kuisTerbaru as $k)
                                <tr>
                                    <td class="py-3 font-semibold text-slate-800">{{ $k->user?->name ?? 'Akun dihapus' }}</td>
                                    <td class="text-slate-500">{{ $k->submitted_at->diffForHumans() }}</td>
                                    <td class="text-center text-slate-600">{{ $k->benar }}/{{ $k->total }}</td>
                                    <td class="text-right font-black {{ $k->nilai >= 70 ? 'text-emerald-600' : 'text-orange-500' }}">{{ $k->nilai }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-slate-900">Feedback terbaru</h3>
                <a href="{{ route('admin.feedback.index') }}" class="text-sm font-bold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            @forelse($feedbackTerbaru as $f)
                <div class="py-3 border-b last:border-0 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="font-semibold text-slate-800 truncate">{{ $f->subjek ?: '(tanpa subjek)' }}</div>
                        <div class="text-xs text-slate-500">{{ $f->nama }} • {{ $f->tipe }} • {{ $f->created_at->diffForHumans() }}</div>
                    </div>
                    @if($f->rating)<div class="shrink-0 text-amber-500 text-sm font-bold">★ {{ $f->rating }}</div>@endif
                </div>
            @empty
                <p class="mt-6 text-sm text-slate-500">Belum ada feedback.</p>
            @endforelse
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="font-black text-slate-900">Aksi cepat</h3>
            <div class="mt-4 grid gap-3">
                <a href="{{ route('admin.materi.create') }}" class="px-4 py-3 rounded-2xl bg-blue-600 text-white font-bold text-sm text-center hover:bg-blue-700">+ Tambah Materi</a>
                <a href="{{ route('admin.quiz.create') }}" class="px-4 py-3 rounded-2xl bg-slate-900 text-white font-bold text-sm text-center hover:bg-slate-800">+ Tambah Soal</a>
                <a href="{{ route('home') }}" target="_blank" class="px-4 py-3 rounded-2xl border font-bold text-sm text-center text-slate-700 hover:bg-slate-50">Lihat situs ↗</a>
            </div>
        </div>
    </div>
</div>
@endsection
