<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Materi;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $selesai = QuizAttempt::selesai();

        $stats = [
            'materi' => Materi::count(),
            'soal' => Quiz::count(),
            'soal_aktif' => Quiz::aktif()->count(),
            'pelajar' => User::where('is_admin', false)->count(),
            'pelajar_baru' => User::where('is_admin', false)->where('created_at', '>=', now()->subDays(30))->count(),
            'kuis' => (clone $selesai)->count(),
            'rata_nilai' => (int) round((clone $selesai)->avg('nilai') ?? 0),
            'feedback' => Feedback::count(),
            'rating' => round((float) Feedback::whereNotNull('rating')->avg('rating'), 1),
        ];

        $kuisTerbaru = QuizAttempt::selesai()->with('user:id,name,username')->latest('submitted_at')->take(6)->get();
        $feedbackTerbaru = Feedback::latest()->take(5)->get(['id', 'nama', 'subjek', 'tipe', 'rating', 'created_at']);

        // Jumlah kuis per hari selama 7 hari terakhir (grafik batang sederhana).
        $hitung = collect(range(6, 0))->mapWithKeys(fn ($h) => [now()->subDays($h)->toDateString() => 0])->all();
        QuizAttempt::selesai()->where('submitted_at', '>=', now()->subDays(6)->startOfDay())
            ->pluck('submitted_at')
            ->each(function ($t) use (&$hitung) {
                $k = $t->toDateString();
                if (array_key_exists($k, $hitung)) {
                    $hitung[$k]++;
                }
            });
        $harian = collect($hitung);

        return view('admin.layouts.dashboard', compact('stats', 'kuisTerbaru', 'feedbackTerbaru', 'harian'));
    }
}
