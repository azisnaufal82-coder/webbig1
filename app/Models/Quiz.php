<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quizzes';

    public const OPSI = ['a', 'b', 'c', 'd'];

    protected $fillable = [
        'user_id',
        'materi_id',
        'kategori',
        'pertanyaan',
        'a', 'b', 'c', 'd',
        'jawaban',
        'pembahasan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
