@csrf
@if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm">
        <div class="font-bold mb-1">Periksa kembali isian berikut:</div>
        <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-semibold">Kategori</label>
        <input name="kategori" list="daftarKategori" value="{{ old('kategori', $quiz->kategori ?? '') }}" required maxlength="100"
               placeholder="mis. Peta, Kartografi…" class="w-full border rounded-lg px-3 py-2 mt-1 outline-none focus:ring-2 focus:ring-blue-500">
        <datalist id="daftarKategori">@foreach($daftarKategori as $k)<option value="{{ $k }}">@endforeach</datalist>
    </div>
    <div>
        <label class="text-sm font-semibold">Materi terkait <span class="font-normal text-slate-400">— opsional</span></label>
        <select name="materi_id" class="w-full border rounded-lg px-3 py-2 mt-1">
            <option value="">— Umum (tidak terkait bab tertentu) —</option>
            @foreach($materis as $m)
                <option value="{{ $m->id }}" @selected((string) old('materi_id', $quiz->materi_id ?? '') === (string) $m->id)>{{ $m->judul }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label class="text-sm font-semibold">Pertanyaan</label>
    <textarea name="pertanyaan" rows="3" required maxlength="1000" class="w-full border rounded-lg px-3 py-2 mt-1">{{ old('pertanyaan', $quiz->pertanyaan ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach(['a','b','c','d'] as $o)
        <div>
            <label class="text-sm font-semibold">Pilihan {{ strtoupper($o) }}</label>
            <input name="{{ $o }}" value="{{ old($o, $quiz->$o ?? '') }}" required maxlength="255" class="w-full border rounded-lg px-3 py-2 mt-1">
        </div>
    @endforeach
</div>

<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-semibold">Jawaban benar</label>
        <select name="jawaban" class="w-full border rounded-lg px-3 py-2 mt-1">
            @foreach(['a','b','c','d'] as $o)
                <option value="{{ $o }}" @selected(old('jawaban', $quiz->jawaban ?? 'a') === $o)>{{ strtoupper($o) }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end">
        <label class="flex items-center gap-2 text-sm pb-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $quiz->is_active ?? true))>
            Aktifkan soal (muncul di kuis)
        </label>
    </div>
</div>

<div>
    <label class="text-sm font-semibold">Pembahasan <span class="font-normal text-slate-400">— opsional, tampil setelah kuis selesai</span></label>
    <textarea name="pembahasan" rows="3" maxlength="2000" class="w-full border rounded-lg px-3 py-2 mt-1">{{ old('pembahasan', $quiz->pembahasan ?? '') }}</textarea>
</div>
