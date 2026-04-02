<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = $request->query('status', '');

        $query = Quiz::query();

        // Filter pencarian pertanyaan
        if ($q !== '') {
            $query->where('pertanyaan', 'like', "%{$q}%");
        }

        // Filter kategori
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        // Filter status aktif/nonaktif
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        return view('admin.quiz.index', compact('items', 'q', 'kategori', 'status'));
    }

    public function create()
    {
        return view('admin.quiz.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori'   => 'required|string|max:100',
            'pertanyaan' => 'required|string',
            'a'          => 'required|string',
            'b'          => 'required|string',
            'c'          => 'required|string',
            'd'          => 'required|string',
            'jawaban'    => 'required|in:a,b,c,d',
            'pembahasan' => 'nullable|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Quiz::create($data);

        return redirect()
            ->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz)
    {
        return view('admin.quiz.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'kategori'   => 'required|string|max:100',
            'pertanyaan' => 'required|string',
            'a'          => 'required|string',
            'b'          => 'required|string',
            'c'          => 'required|string',
            'd'          => 'required|string',
            'jawaban'    => 'required|in:a,b,c,d',
            'pembahasan' => 'nullable|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $quiz->update($data);

        return redirect()
            ->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil diupdate.');
    }

    public function toggle(Quiz $quiz)
    {
        $quiz->is_active = !$quiz->is_active;
        $quiz->save();

        return back()->with('success', 'Status quiz berhasil diubah.');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return back()->with('success', 'Quiz berhasil dihapus.');
    }
}
