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
        if (!Schema::hasColumn('materis', 'user_id')) {
            Schema::table('materis', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id');
            });
        }

        // Step 2: Isi data user_id dengan user pertama (admin)
        $adminUser = DB::table('users')->first();
        if ($adminUser) {
            DB::table('materis')->whereNull('user_id')->update(['user_id' => $adminUser->id]);
        }

        // Step 3: Ubah kolom menjadi NOT nullable
        Schema::table('materis', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
        });

        // Step 4: Tambahkan foreign key constraint
        $this->addForeignKeyIfNotExists('materis', 'user_id', 'users', 'id');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('materis', function (Blueprint $table) {
            $table->dropForeignIdFor('User');
        });
    }

    /**
     * Helper function to add foreign key if it doesn't exist
     */
    private function addForeignKeyIfNotExists($table, $column, $references, $on)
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
