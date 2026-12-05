<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu kali pengerjaan kuis: soal yang dibagikan disimpan di server, nilai dihitung dari semua soal itu. */
class QuizAttempt extends Model
{
    protected $fillable = [
        'user_id', 'quiz_ids', 'jawaban', 'total', 'benar', 'nilai', 'started_at', 'submitted_at',
    ];

    protected $casts = [
        'quiz_ids' => 'array',
        'jawaban' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSelesai($query)
    {
        return $query->whereNotNull('submitted_at');
    }

    public function predikat(): string
    {
        return match (true) {
            $this->nilai >= 85 => 'Sangat Baik',
            $this->nilai >= 70 => 'Baik',
            $this->nilai >= 55 => 'Cukup',
            default => 'Perlu Belajar Lagi',
        };
    }
}
