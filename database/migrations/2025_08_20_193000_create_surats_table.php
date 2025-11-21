<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();

            // Relasi ke users (pemohon)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Relasi ke jenis surat
            $table->foreignId('jenis_id')->constrained('jenis_surats')->onDelete('cascade');

            // Relasi ke status
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
