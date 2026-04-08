<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // ID Admin yang mengajukan
            $table->string('title'); // Judul Materi
            $table->text('description'); // Deskripsi & Link File
            $table->string('character_choice'); // Pilihan Karakter (Renji/Yui)
            // Status default: MENUNGGU RESPON
            $table->string('status')->default('MENUNGGU RESPON'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_submissions');
    }
};