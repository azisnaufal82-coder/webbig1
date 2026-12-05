<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** is_admin sengaja TIDAK fillable: pendaftar tidak bisa menjadikan dirinya admin. */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /** Nama tampilan: username kalau ada, selain itu nama depan. */
    public function sapaan(): string
    {
        return $this->username ?: strtok((string) $this->name, ' ');
    }

    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
