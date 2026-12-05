<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public const JUMLAH_SOAL = 25;

    public function intro()
    {
        $total = Quiz::aktif()->count();
        $riwayat = auth()->check()
            ? auth()->user()->quizAttempts()->selesai()->latest('submitted_at')->take(5)->get()
            : collect();

        return view('pages.quiz_intro', [
            'total' => $total,
            'jumlahSoal' => min(self::JUMLAH_SOAL, $total),
            'riwayat' => $riwayat,
            'terbaik' => $riwayat->max('nilai'),
        ]);
    }

    /** Membagikan soal: daftar soal disimpan di server (QuizAttempt), bukan dipercaya dari browser. */
    public function index()
    {
        $quizzes = Quiz::aktif()->inRandomOrder()->limit(self::JUMLAH_SOAL)->get(['id', 'kategori', 'pertanyaan', 'a', 'b', 'c', 'd']);

        if ($quizzes->isEmpty()) {
            return redirect()->route('quiz.intro')->with('error', 'Belum ada soal aktif. Silakan coba lagi nanti.');
        }

        $attempt = QuizAttempt::create([
            'user_id' => auth()->id(),
            'quiz_ids' => $quizzes->pluck('id')->all(),
            'total' => $quizzes->count(),
            'started_at' => now(),
        ]);

        return view('pages.quiz_wizard', compact('quizzes', 'attempt'));
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'attempt_id' => ['required', 'integer'],
            'jawaban' => ['nullable', 'array'],
            'jawaban.*' => ['nullable', 'in:a,b,c,d'],
        ]);

        $attempt = QuizAttempt::where('id', $data['attempt_id'])->where('user_id', auth()->id())->first();
        if (! $attempt) {
            return redirect()->route('quiz.intro')->with('error', 'Sesi kuis tidak ditemukan. Silakan mulai ulang.');
        }
        if ($attempt->submitted_at) {
            return redirect()->route('quiz.result', $attempt);
        }

        // Hanya soal yang memang dibagikan di sesi ini yang dinilai; soal tidak dijawab = salah.
        $jawaban = collect($data['jawaban'] ?? [])->only($attempt->quiz_ids)->map(fn ($v) => (string) $v)->all();
        $kunci = Quiz::whereIn('id', $attempt->quiz_ids)->pluck('jawaban', 'id');
        $benar = collect($attempt->quiz_ids)->filter(fn ($id) => isset($jawaban[$id], $kunci[$id]) && $jawaban[$id] === $kunci[$id])->count();
        $total = count($attempt->quiz_ids);

        $attempt->update([
            'jawaban' => $jawaban,
            'benar' => $benar,
            'total' => $total,
            'nilai' => $total ? (int) round($benar / $total * 100) : 0,
            'submitted_at' => now(),
        ]);

        return redirect()->route('quiz.result', $attempt);
    }

    public function result(QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id() && $attempt->submitted_at, 404);

        $soal = Quiz::whereIn('id', $attempt->quiz_ids)->get()->keyBy('id');
        $detail = [];
        foreach ($attempt->quiz_ids as $id) {
            $q = $soal[$id] ?? null;
            if (! $q) {
                continue; // soal sudah dihapus admin
            }
            $pilih = $attempt->jawaban[$id] ?? '';
            $detail[] = [
                'pertanyaan' => $q->pertanyaan,
                'pilih_huruf' => strtoupper($pilih),
                'pilih_teks' => in_array($pilih, Quiz::OPSI, true) ? $q->$pilih : '',
                'jawaban_huruf' => strtoupper($q->jawaban),
                'jawaban_teks' => in_array($q->jawaban, Quiz::OPSI, true) ? $q->{$q->jawaban} : '',
                'isBenar' => $pilih !== '' && $pilih === $q->jawaban,
                'pembahasan' => $q->pembahasan,
            ];
        }

        return view('pages.quiz_result', [
            'attempt' => $attempt,
            'nilai' => $attempt->nilai,
            'benar' => $attempt->benar,
            'salah' => $attempt->total - $attempt->benar,
            'total' => $attempt->total,
            'detail' => $detail,
        ]);
    }
}
