<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deleted_users', function (Blueprint $table) {
            $table->id();
            // Kita simpan data penting saja
            $table->string('name');
            $table->string('email'); // Tidak perlu unique disini, karena hanya riwayat
            $table->string('username')->nullable();
            $table->integer('points')->default(0);
            $table->integer('materials_completed')->default(0);
            $table->timestamp('account_created_at'); // Kapan dia daftar dulu
            $table->timestamp('deleted_at_timestamp'); // Kapan dihapus admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deleted_users');
    }
};