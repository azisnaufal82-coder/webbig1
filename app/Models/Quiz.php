<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quizzes';

    protected $fillable = [
        'user_id',
        'materi_id',
        'kategori',
        'pertanyaan',
        'a','b','c','d',
        'jawaban',
        'pembahasan',
        'is_active',
    ];

    // Relasi Many-to-One
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
