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
        Schema::create('help_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Siapa yang melapor
            $table->string('category'); // Kategori masalah (Akun, Bug, Konten, dll)
            $table->text('description'); // Deskripsi keluhan
            $table->string('status')->default('pending'); // Status: pending, processed, resolved
            $table->text('admin_response')->nullable(); // Jawaban admin nantinya
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('help_tickets');
    }
};