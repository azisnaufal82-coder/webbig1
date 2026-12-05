@extends('admin.layouts.app', ['title' => 'Manajemen Materi'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Materi</h2>
            <p class="text-slate-500 text-sm">Bab materi yang tampil di halaman Materi, sesuai urutan.</p>
        </div>
        <a href="{{ route('admin.materi.create') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-sm hover:bg-blue-700 text-center">+ Tambah Materi</a>
    </div>

    <form method="GET" class="flex gap-2 max-w-md">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau kategori…" class="flex-1 border rounded-xl px-4 py-2 text-sm">
        <button class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-bold">Cari</button>
    </form>

    <div class="bg-white border rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 w-16">Urutan</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-center">Soal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($items as $m)
                    <tr>
                        <td class="px-4 py-3 font-bold text-slate-500">{{ $m->urutan }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900">{{ $m->judul }}</div>
                            <a href="{{ route('materi.detail', $m) }}" target="_blank" class="text-xs text-blue-600 hover:underline">/materi/{{ $m->slug }} ↗</a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $m->kategori }}</td>
                        <td class="px-4 py-3 text-center text-slate-600">{{ $m->quizzes_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.materi.edit', $m->id) }}" class="px-3 py-1.5 rounded-lg border text-xs font-bold hover:bg-slate-50">Edit</a>
                                <form method="POST" action="{{ route('admin.materi.destroy', $m->id) }}" onsubmit="return confirm('Hapus materi {{ addslashes($m->judul) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 disabled:opacity-40 disabled:cursor-not-allowed"
                                            @disabled($m->quizzes_count > 0)
                                            title="{{ $m->quizzes_count > 0 ? 'Masih dipakai ' . $m->quizzes_count . ' soal' : 'Hapus' }}">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada materi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection
