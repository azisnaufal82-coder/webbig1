@extends('admin.layouts.app', ['title' => 'Manajemen Quiz'])

@section('content')
<div class="flex justify-between items-center mb-4">
  <div>
    <div class="font-semibold text-lg">Daftar Quiz</div>
    <div class="text-sm text-slate-500">Kelola soal pilihan ganda.</div>
  </div>

  <a href="{{ route('admin.quiz.create') }}"
     class="px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm">
    + Tambah Soal
  </a>
</div>

@php $kategoriOptions = $daftarKategori; @endphp

<form method="GET" action="{{ route('admin.quiz.index') }}"
      class="bg-white border rounded-2xl shadow-sm p-4 mb-4">
  <div class="grid md:grid-cols-4 gap-3">

    {{-- Search pertanyaan --}}
    <div class="md:col-span-2">
      <label class="text-xs text-slate-500">Cari pertanyaan</label>
      <input type="text" name="q" value="{{ $q ?? request('q') }}"
             placeholder="contoh: BIG, peta, SIG..."
             class="w-full border rounded-lg px-3 py-2">
    </div>

    {{-- Filter kategori --}}
    <div>
      <label class="text-xs text-slate-500">Kategori</label>
      <select name="kategori" class="w-full border rounded-lg px-3 py-2">
        <option value="">Semua</option>
        @foreach($kategoriOptions as $opt)
          <option value="{{ $opt }}" @selected(($kategori ?? request('kategori')) === $opt)>
            {{ $opt }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- Filter status --}}
    <div>
      <label class="text-xs text-slate-500">Status</label>
      <select name="status" class="w-full border rounded-lg px-3 py-2">
        <option value="">Semua</option>
        <option value="active" @selected(($status ?? request('status')) === 'active')>
          Aktif
        </option>
        <option value="inactive" @selected(($status ?? request('status')) === 'inactive')>
          Nonaktif
        </option>
      </select>
    </div>
  </div>

  <div class="flex items-center gap-2 mt-3">
    <button class="px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm">
      Terapkan
    </button>

    <a href="{{ route('admin.quiz.index') }}"
       class="px-4 py-2 rounded-lg border hover:bg-slate-50 text-sm">
      Reset
    </a>

    @if(request()->filled('q') || request()->filled('kategori') || request()->filled('status'))
      <span class="text-xs text-slate-500">
        Menampilkan hasil filter
      </span>
    @endif
  </div>
</form>

<div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-50 text-slate-600">
        <tr>
          <th class="px-4 py-3">Kategori</th>
          <th class="px-4 py-3">Pertanyaan</th>
          <th class="px-4 py-3 text-center">Jawaban</th>
          <th class="px-4 py-3 text-center">Status</th>
          <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
      </thead>

      <tbody class="divide-y">
        @forelse($items as $item)
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 text-slate-600">
              {{ $item->kategori }}
            </td>

            <td class="px-4 py-3 font-medium">
              {{ \Illuminate\Support\Str::limit($item->pertanyaan, 80) }}
                            @if($item->materi)<div class="text-xs text-blue-600 mt-0.5">Materi: {{ $item->materi->judul }}</div>@endif
            </td>

            <td class="px-4 py-3 text-center font-bold uppercase">
              {{ strtoupper($item->jawaban) }}
            </td>

            {{-- Status Toggle --}}
            <td class="px-4 py-3 text-center">
              <form method="POST" action="{{ route('admin.quiz.toggle', $item) }}">
                @csrf
                @method('PATCH')

                <button type="submit"
                  class="px-2 py-1 text-xs rounded-full
                    {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}"
                  title="Klik untuk ubah status">
                  {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
              </form>
            </td>

            <td class="px-4 py-3 text-right flex justify-end gap-2">
              <a href="{{ route('admin.quiz.edit', $item) }}"
                 class="px-3 py-1 rounded-lg border hover:bg-slate-50">
                Edit
              </a>

              <form method="POST"
                    action="{{ route('admin.quiz.destroy', $item) }}"
                    onsubmit="return confirm('Hapus soal ini?')">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 rounded-lg bg-red-600 text-white hover:bg-red-700">
                  Hapus
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center py-6 text-slate-500">
              Belum ada data quiz.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="p-4">
    {{ $items->links() }}
  </div>
</div>
@endsection
