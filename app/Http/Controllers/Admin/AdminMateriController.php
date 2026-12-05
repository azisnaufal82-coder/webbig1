<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Support\HtmlAman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMateriController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Materi::query()
            ->withCount('quizzes')
            ->when($q !== '', fn ($w) => $w->where(fn ($w) => $w->where('judul', 'like', "%{$q}%")->orWhere('kategori', 'like', "%{$q}%")))
            ->terurut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.materi.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('admin.materi.form', ['materi' => new Materi(['urutan' => (int) Materi::max('urutan') + 1])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['user_id'] = $request->user()->id;

        $materi = Materi::create($data);

        return redirect()->route('admin.materi.index')->with('success', "Materi \"{$materi->judul}\" berhasil ditambahkan.");
    }

    public function edit(Materi $materi)
    {
        return view('admin.materi.form', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $materi->update($this->validasi($request, $materi));

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $jumlah = $materi->quizzes()->count();
        if ($jumlah > 0) {
            return back()->with('error', "Materi \"{$materi->judul}\" masih dipakai {$jumlah} soal. Pindahkan atau hapus soalnya dulu.");
        }

        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    private function validasi(Request $request, ?Materi $materi = null): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/', Rule::unique('materis', 'slug')->ignore($materi?->id)],
            'kategori' => ['required', 'string', 'max:100'],
            'urutan' => ['required', 'integer', 'min:0', 'max:9999'],
            'ringkasan' => ['required', 'string', 'max:500'],
            'isi' => ['required', 'string', 'max:100000'],
        ], ['slug.regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung.']);

        // Isi materi berupa HTML: tag berbahaya (script, iframe, onclick, javascript:) dibuang sebelum disimpan.
        $data['isi'] = HtmlAman::bersihkan($data['isi']);
        if (empty($data['slug'])) {
            unset($data['slug']); // dibuat otomatis dari judul
        }

        return $data;
    }
}
