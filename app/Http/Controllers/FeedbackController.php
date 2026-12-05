<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    public const TIPE = ['Saran', 'Kritik', 'Pertanyaan', 'Bug'];

    public function index()
    {
        return view('pages.feedback');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'subjek' => ['required', 'string', 'max:120'],
            'pesan' => ['required', 'string', 'min:10', 'max:2000'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'tipe' => ['nullable', Rule::in(self::TIPE)],
        ], [
            'pesan.min' => 'Pesan minimal 10 karakter supaya kami bisa memahami maksudnya.',
        ]);

        // User login: nama & email diambil dari akun (bukan dari form yang bisa diubah).
        if ($user = $request->user()) {
            $data['user_id'] = $user->id;
            $data['nama'] = $user->name;
            $data['email'] = $user->email;
        }
        $data['tipe'] = $data['tipe'] ?? 'Saran';

        Feedback::create($data);

        return redirect()->route('feedback.index')->with('success', 'Terima kasih! Masukan Anda sudah kami terima.');
    }
}
