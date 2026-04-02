@extends('admin.layouts.app', ['title' => 'Tambah Quiz'])

@section('content')
<form method="POST" action="{{ route('admin.quiz.store') }}" 
      class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">
    @csrf

    <div>
        <label class="text-sm font-medium">Kategori</label>
        <input name="kategori"
               value="{{ old('kategori') }}"
               placeholder="Masukkan kategori..."
               class="w-full border rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">
        @error('kategori')
            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Pertanyaan</label>
        <textarea name="pertanyaan" rows="3"
                  class="w-full border rounded-lg px-3 py-2">{{ old('pertanyaan') }}</textarea>
        @error('pertanyaan')
            <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach(['a','b','c','d'] as $o)
        <div>
            <label class="text-sm font-medium">Opsi {{ strtoupper($o) }}</label>
            <input name="{{ $o }}"
                   value="{{ old($o) }}"
                   class="w-full border rounded-lg px-3 py-2">
            @error($o)
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
            @enderror
        </div>
        @endforeach
    </div>

    <div>
        <label class="text-sm font-medium">Jawaban Benar</label>
        <select name="jawaban" class="w-full border rounded-lg px-3 py-2">
            @foreach(['a','b','c','d'] as $o)
                <option value="{{ $o }}" @selected(old('jawaban') == $o)>
                    {{ strtoupper($o) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="text-sm font-medium">Pembahasan (Opsional)</label>
        <textarea name="pembahasan" rows="3"
                  class="w-full border rounded-lg px-3 py-2">{{ old('pembahasan') }}</textarea>
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox"
               name="is_active"
               value="1"
               id="is_active"
               {{ old('is_active', true) ? 'checked' : '' }}>
        <label for="is_active" class="text-sm">Aktifkan soal</label>
    </div>

    <div class="pt-2">
        <button class="px-6 py-2 rounded-lg bg-blue-700 text-white hover:bg-blue-800 transition">
            Simpan Quiz
        </button>
        <a href="{{ route('admin.quiz.index') }}" 
           class="ml-2 text-sm text-gray-500">
            Batal
        </a>
    </div>
</form>
@endsection
