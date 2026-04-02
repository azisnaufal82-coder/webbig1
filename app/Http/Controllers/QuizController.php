<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;

class QuizController extends Controller
{
    public function intro()
    {
        $total = Quiz::query()->where('is_active', true)->count();
        return view('pages.quiz_intro', compact('total'));
    }

    public function index()
    {
        
        $quizzes = Quiz::query()
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(25)
            ->get();

        return view('pages.quiz_wizard', compact('quizzes'));
    }

    public function submit(Request $request)
    {
        $jawaban = $request->input('jawaban', []); // jawaban[id] = a/b/c/d
        $ids = array_keys($jawaban);

        $quizzes = Quiz::query()->whereIn('id', $ids)->get();

        $benar = 0;
        $detail = [];

        foreach ($quizzes as $q) {
            $pilih = $jawaban[$q->id] ?? ''; // Contoh: 'a', 'b', 'c', 'd', atau kosong
            $kunci = $q->jawaban;            // Kunci jawaban dari database

            $isBenar = ($pilih === $kunci);
            if ($isBenar) $benar++;

            // Mengambil teks dari kolom a/b/c/d berdasarkan huruf yang dipilih
            $teksPilih = '';
            if (in_array($pilih, ['a', 'b', 'c', 'd'])) {
                $teksPilih = $q->$pilih; // Menarik isi kolom sesuai huruf
            }

            // Mengambil teks untuk kunci jawaban
            $teksKunci = '';
            if (in_array($kunci, ['a', 'b', 'c', 'd'])) {
                $teksKunci = $q->$kunci;
            }

            $detail[] = [
                'pertanyaan' => $q->pertanyaan,
                'pilih_huruf' => strtoupper($pilih),
                'pilih_teks' => $teksPilih,
                'jawaban_huruf' => strtoupper($kunci),
                'jawaban_teks' => $teksKunci,
                'isBenar' => $isBenar,
                'pembahasan' => $q->pembahasan,
            ];
        }

        $total = count($quizzes);
        $salah = $total - $benar;
        $nilai = $total > 0 ? round(($benar / $total) * 100) : 0;

        return view('pages.quiz_result', compact('benar', 'salah', 'nilai', 'total', 'detail'));
    }
}
