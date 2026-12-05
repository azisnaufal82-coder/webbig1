<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'ringkasan',
        'isi',
    ];

    // Relasi Many-to-One
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi One-to-Many
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}