<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'statistik' => [
                'materi' => Materi::count(),
                'soal' => Quiz::aktif()->count(),
                'pelajar' => User::where('is_admin', false)->count(),
                'kuis' => QuizAttempt::selesai()->count(),
            ],
            'materiTerbaru' => Materi::terurut()->take(3)->get(['id', 'judul', 'slug', 'kategori', 'ringkasan']),
        ]);
    }

    public function materi(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $materis = Materi::terurut()
            ->when($q !== '', fn ($w) => $w->where(fn ($w) => $w->where('judul', 'like', "%{$q}%")
                ->orWhere('kategori', 'like', "%{$q}%")
                ->orWhere('ringkasan', 'like', "%{$q}%")
                ->orWhere('isi', 'like', "%{$q}%")))
            ->get();

        return view('pages.materi', compact('materis', 'q'));
    }

    public function materiDetail(Materi $materi)
    {
        $semua = Materi::terurut()->get(['id', 'judul', 'slug', 'kategori']);
        $posisi = $semua->search(fn ($m) => $m->id === $materi->id);

        return view('pages.materi_detail', [
            'materi' => $materi,
            'semua' => $semua,
            'sebelum' => $posisi > 0 ? $semua[$posisi - 1] : null,
            'sesudah' => $semua[$posisi + 1] ?? null,
            'nomor' => $posisi + 1,
        ]);
    }

    public function peta()
    {
        return view('pages.peta');
    }
}
