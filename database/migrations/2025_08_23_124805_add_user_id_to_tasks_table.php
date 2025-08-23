<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Tambahkan kolom user_id setelah kolom project_id
            // nullable() berarti tugas boleh tidak memiliki anggota
            // constrained() akan menghubungkannya ke tabel 'users'
            $table->foreignId('user_id')->after('project_id')->nullable()->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Kode ini akan dijalankan jika kita melakukan rollback
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
