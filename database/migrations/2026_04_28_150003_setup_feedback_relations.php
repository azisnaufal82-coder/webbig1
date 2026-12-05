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
        if (!Schema::hasColumn('feedback', 'user_id')) {
            Schema::table('feedback', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id');
            });
        }

        // Untuk feedback, kita biarkan nullable untuk support anonymous feedback
        // Step 2: Tambahkan foreign key constraint
        $this->addForeignKeyIfNotExists('feedback', 'user_id', 'users', 'id', 'feedback_user_id_foreign');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropForeignIdFor('User');
        });
    }

    /**
     * Helper function to add foreign key if it doesn't exist
     */
    private function addForeignKeyIfNotExists($table, $column, $references, $on, $constraintName)
    {
        try {
            Schema::table($table, function (Blueprint $table) use ($column, $references, $on) {
                $table->foreign($column)->references($on)->on($references)->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, ignore
        }
    }
};
