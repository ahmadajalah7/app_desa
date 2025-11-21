<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data akun dasar
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // Role pengguna: admin / penduduk
            $table->enum('role', ['admin', 'penduduk'])->default('penduduk');

            // Status verifikasi akun penduduk
            // pending = baru daftar, belum diverifikasi
            // active  = sudah diverifikasi admin, bisa login
            // rejected = ditolak admin
            $table->enum('status', ['pending', 'active', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
