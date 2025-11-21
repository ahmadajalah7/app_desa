<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persyaratan_surats', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel surats
            $table->foreignId('surat_id')->constrained('surats')->onDelete('cascade');

            // Nama field persyaratan (contoh: nik, nama_pasangan, alamat, dll)
            $table->string('field');

            // Nilai yang diinput penduduk
            $table->text('value');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persyaratan_surats');
    }
};
