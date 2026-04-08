<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable(); // Foto Profil
            $table->string('cover_photo')->nullable(); // Foto Latar Belakang
            $table->integer('points')->default(0);
            $table->integer('login_streak')->default(1);
            $table->integer('materials_completed')->default(0);
            $table->string('rank_name')->default('Pemula');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'cover_photo', 'points', 'login_streak', 'materials_completed', 'rank_name']);
        });
    }
};