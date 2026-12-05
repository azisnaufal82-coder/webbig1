<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * - materis.slug (URL /materi/{slug}) + urutan tampil
 * - quiz_attempts: riwayat nilai kuis per user (soal yang dibagikan disimpan di server → nilai tidak bisa dicurangi)
 * - quizzes.materi_id boleh kosong (soal umum), user_id = pembuat soal
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materis', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('judul');
            $table->unsignedInteger('urutan')->default(0)->after('slug');
        });

        $dipakai = [];
        foreach (DB::table('materis')->orderBy('id')->get(['id', 'judul']) as $m) {
            $dasar = Str::slug($m->judul) ?: 'materi';
            $slug = $dasar;
            for ($i = 2; in_array($slug, $dipakai, true); $i++) {
                $slug = "{$dasar}-{$i}";
            }
            $dipakai[] = $slug;
            DB::table('materis')->where('id', $m->id)->update(['slug' => $slug, 'urutan' => $m->id]);
        }

        Schema::table('materis', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
            $table->unique('slug');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('materi_id')->nullable()->change();
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('quiz_ids');
            $table->json('jawaban')->nullable();
            $table->unsignedSmallInteger('total')->default(0);
            $table->unsignedSmallInteger('benar')->default(0);
            $table->unsignedTinyInteger('nilai')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'submitted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');

        Schema::table('materis', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'urutan']);
        });
    }
};
