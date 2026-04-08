<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom JSON untuk menyimpan progres per materi
            // Contoh: {"python_pemula_pengenalan": 3, "python_pemula_tipe_data": 5}
            $table->json('course_progress')->nullable(); 
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('course_progress');
        });
    }
};