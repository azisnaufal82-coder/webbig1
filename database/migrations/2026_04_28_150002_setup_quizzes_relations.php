<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Pastikan kolom user_id ada (nullable)
        if (!Schema::hasColumn('quizzes', 'user_id')) {
            Schema::table('quizzes', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id');
            });
        }

        // Step 2: Pastikan kolom materi_id ada (nullable)
        if (!Schema::hasColumn('quizzes', 'materi_id')) {
            Schema::table('quizzes', function (Blueprint $table) {
                $table->foreignId('materi_id')->nullable()->after('user_id');
            });
        }

        // Step 3: Isi data dengan user dan materi pertama
        $adminUser = DB::table('users')->first();
        $firstMateri = DB::table('materis')->first();

        if ($adminUser) {
            DB::table('quizzes')->whereNull('user_id')->update(['user_id' => $adminUser->id]);
        }
        if ($firstMateri) {
            DB::table('quizzes')->whereNull('materi_id')->update(['materi_id' => $firstMateri->id]);
        }

        // Step 4: Ubah kolom menjadi NOT nullable
        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
            $table->unsignedBigInteger('materi_id')->change();
        });

        // Step 5: Tambahkan foreign key constraints
        $this->addForeignKeyIfNotExists('quizzes', 'user_id', 'users', 'id', 'quizzes_user_id_foreign');
        $this->addForeignKeyIfNotExists('quizzes', 'materi_id', 'materis', 'id', 'quizzes_materi_id_foreign');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeignIdFor('User');
            $table->dropForeignIdFor('Materi');
        });
    }

    /**
     * Helper function to add foreign key if it doesn't exist
     */
    private function addForeignKeyIfNotExists($table, $column, $references, $on, $constraintName)
    {
        try {
            Schema::table($table, function (Blueprint $table) use ($column, $references, $on) {
                $table->foreign($column)->references($on)->on($references)->onDelete('cascade');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, ignore
        }
    }
};
