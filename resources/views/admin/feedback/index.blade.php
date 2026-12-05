@extends('admin.layouts.app', ['title' => 'Manajemen Feedback'])

@section('content')
<div class="space-y-6">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Daftar Feedback</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola saran, kritik, dan pertanyaan dari pengguna.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-sm font-semibold">
            @foreach(['' => 'Semua', 'Saran' => 'Saran', 'Kritik' => 'Kritik', 'Pertanyaan' => 'Pertanyaan', 'Bug' => 'Kendala'] as $v => $l)
                <a href="{{ route('admin.feedback.index', $v ? ['tipe' => $v] : []) }}"
                   class="px-3 py-1.5 rounded-lg {{ $tipe === $v ? 'bg-blue-600 text-white' : 'bg-white border text-slate-600 hover:bg-slate-50' }}">{{ $l }}</a>
            @endforeach
        </div>
    </div>

    {{-- KOTAK TABEL --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                {{-- HEADER TABEL --}}
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-10 text-center">No</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Nama & Email</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Subjek</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-1/3">Pesan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Rating</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                
                {{-- ISI TABEL --}}
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($items as $index => $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        
                        {{-- No --}}
                        <td class="px-6 py-4 text-sm text-center text-slate-500">
                            {{ $items->firstItem() + $index }}
                        </td>

                        {{-- Nama & Email --}}
                        <td class="px-6 py-4 align-top">
                            <div class="font-bold text-slate-900 text-sm">{{ $item->nama }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $item->email ?: 'tanpa email' }}@if($item->user) • <span class="text-blue-600">{{ '@' . $item->user->username }}</span>@endif</div>
                        </td>

                        {{-- Subjek --}}
                        <td class="px-6 py-4 align-top text-sm font-medium text-slate-700">
                            {{ $item->subjek ?? '-' }}
                        </td>

                        {{-- Pesan (Dibatasi 2 baris agar rapi) --}}
                        <td class="px-6 py-4 align-top text-sm text-slate-600">
                            <p class="line-clamp-2" title="{{ $item->pesan }}">
                                {{ $item->pesan }}
                            </p>
                        </td>

                        {{-- Rating --}}
                        <td class="px-6 py-4 align-top text-center">
                            @if($item->rating)
                                <span class="inline-flex items-center px-2 py-1 rounded bg-amber-50 text-amber-600 text-xs font-bold border border-amber-100">
                                    ★ {{ $item->rating }}
                                </span>
                            @else
                                <span class="text-slate-400 text-xs">-</span>
                            @endif
                        </td>

                        {{-- Tipe --}}
                        <td class="px-6 py-4 align-top text-center">
                            <span class="inline-flex px-2 py-1 rounded bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wide border border-blue-100">
                                {{ $item->tipe ?? 'Umum' }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 align-top text-center">
                            <form action="{{ route('admin.feedback.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus feedback ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg text-xs font-bold transition-all">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center">
                                <svg class="w-10 h-10 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <span class="text-sm">Belum ada data feedback masuk.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
            {{ $items->links() }}
        </div>
        @endif
    </div>

</div>
@endsection