<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'subjek',
        'pesan',
        'rating',
        'tipe',
    ];

    // Relasi Many-to-One
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
