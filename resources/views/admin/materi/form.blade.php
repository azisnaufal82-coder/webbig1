@extends('admin.layouts.app', ['title' => $materi->exists ? 'Edit Materi' : 'Tambah Materi'])

@section('content')
<form method="POST" action="{{ $materi->exists ? route('admin.materi.update', $materi->id) : route('admin.materi.store') }}"
      class="bg-white border rounded-2xl shadow-sm p-6 space-y-5 max-w-4xl">
    @csrf
    @if($materi->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm">
            <div class="font-bold mb-1">Periksa kembali isian berikut:</div>
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid md:grid-cols-6 gap-4">
        <div class="md:col-span-4">
            <label class="text-sm font-semibold">Judul</label>
            <input name="judul" value="{{ old('judul', $materi->judul) }}" required maxlength="200" class="w-full border rounded-lg px-3 py-2 mt-1">
        </div>
        <div class="md:col-span-1">
            <label class="text-sm font-semibold">Urutan</label>
            <input type="number" name="urutan" min="0" value="{{ old('urutan', $materi->urutan) }}" required class="w-full border rounded-lg px-3 py-2 mt-1">
        </div>
        <div class="md:col-span-1">
            <label class="text-sm font-semibold">Kategori</label>
            <input name="kategori" value="{{ old('kategori', $materi->kategori) }}" required maxlength="100" class="w-full border rounded-lg px-3 py-2 mt-1">
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Slug URL <span class="font-normal text-slate-400">— opsional, dibuat otomatis dari judul</span></label>
        <div class="flex items-center mt-1">
            <span class="px-3 py-2 rounded-l-lg border border-r-0 bg-slate-50 text-slate-500 text-sm">/materi/</span>
            <input name="slug" value="{{ old('slug', $materi->slug) }}" maxlength="200" placeholder="pengantar-geospasial" class="flex-1 border rounded-r-lg px-3 py-2">
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Ringkasan</label>
        <textarea name="ringkasan" rows="2" required maxlength="500" class="w-full border rounded-lg px-3 py-2 mt-1">{{ old('ringkasan', $materi->ringkasan) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-semibold">Isi materi (HTML)</label>
        <textarea name="isi" rows="18" required class="w-full border rounded-lg px-3 py-2 mt-1 font-mono text-xs leading-relaxed">{{ old('isi', $materi->isi) }}</textarea>
        <p class="text-xs text-slate-500 mt-1">Boleh memakai &lt;p&gt;, &lt;h3&gt;, &lt;ul&gt;/&lt;li&gt;, &lt;strong&gt;, &lt;blockquote&gt;, &lt;a&gt;, &lt;img&gt;, tabel. Script dan atribut berbahaya otomatis dibuang saat disimpan.</p>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button class="px-6 py-2.5 rounded-lg bg-blue-700 text-white font-bold hover:bg-blue-800 transition">{{ $materi->exists ? 'Simpan Perubahan' : 'Simpan Materi' }}</button>
        <a href="{{ route('admin.materi.index') }}" class="text-sm text-slate-500 hover:text-slate-800">Batal</a>
    </div>
</form>
@endsection
