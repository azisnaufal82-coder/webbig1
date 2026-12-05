<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = (string) $request->query('status', '');

        $items = Quiz::query()
            ->with('materi:id,judul')
            ->when($q !== '', fn ($w) => $w->where('pertanyaan', 'like', "%{$q}%"))
            ->when($kategori !== '', fn ($w) => $w->where('kategori', $kategori))
            ->when($status === 'active', fn ($w) => $w->where('is_active', true))
            ->when($status === 'inactive', fn ($w) => $w->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = Quiz::query()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('admin.quiz.index', compact('items', 'q', 'kategori', 'status', 'daftarKategori'));
    }

    public function create()
    {
        return view('admin.quiz.create', $this->dataForm());
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['user_id'] = $request->user()->id;

        Quiz::create($data);

        return redirect()->route('admin.quiz.index')->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz)
    {
        return view('admin.quiz.edit', ['quiz' => $quiz] + $this->dataForm());
    }

    public function update(Request $request, Quiz $quiz)
    {
        $quiz->update($this->validasi($request));

        return redirect()->route('admin.quiz.index')->with('success', 'Soal berhasil diperbarui.');
    }

    public function toggle(Quiz $quiz)
    {
        $quiz->update(['is_active' => ! $quiz->is_active]);

        return back()->with('success', $quiz->is_active ? 'Soal diaktifkan.' : 'Soal dinonaktifkan (tidak muncul di kuis).');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    private function dataForm(): array
    {
        return [
            'materis' => Materi::terurut()->get(['id', 'judul']),
            'daftarKategori' => Quiz::query()->distinct()->orderBy('kategori')->pluck('kategori'),
        ];
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'materi_id' => ['nullable', 'exists:materis,id'],
            'kategori' => ['required', 'string', 'max:100'],
            'pertanyaan' => ['required', 'string', 'max:1000'],
            'a' => ['required', 'string', 'max:255'],
            'b' => ['required', 'string', 'max:255'],
            'c' => ['required', 'string', 'max:255'],
            'd' => ['required', 'string', 'max:255'],
            'jawaban' => ['required', 'in:a,b,c,d'],
            'pembahasan' => ['nullable', 'string', 'max:2000'],
        ]);

        $opsi = array_map(fn ($o) => mb_strtolower(trim($data[$o])), Quiz::OPSI);
        if (count(array_unique($opsi)) < 4) {
            throw \Illuminate\Validation\ValidationException::withMessages(['a' => 'Keempat pilihan jawaban harus berbeda.']);
        }

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
