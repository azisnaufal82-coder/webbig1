<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'urutan',
        'kategori',
        'ringkasan',
        'isi',
    ];

    protected static function booted(): void
    {
        static::saving(function (Materi $m) {
            if (empty($m->slug) || $m->isDirty('judul') && ! $m->isDirty('slug')) {
                $m->slug = static::slugUnik($m->judul, $m->id);
            }
        });
    }

    public static function slugUnik(string $judul, ?int $kecualiId = null): string
    {
        $dasar = Str::slug($judul) ?: 'materi';
        $slug = $dasar;
        for ($i = 2; static::where('slug', $slug)->when($kecualiId, fn ($q) => $q->whereKeyNot($kecualiId))->exists(); $i++) {
            $slug = "{$dasar}-{$i}";
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeTerurut($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    /** Perkiraan waktu baca (menit), 200 kata/menit. */
    public function waktuBaca(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->isi)) / 200));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
