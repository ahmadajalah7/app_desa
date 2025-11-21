<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('persyaratans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_id')->constrained('jenis_surats')->onDelete('cascade');
            $table->string('nama_field');   // contoh: "KTP Suami", "KTP Istri", "Nomor KK"
            $table->string('tipe_input');   // text|textarea|number|date|file
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('persyaratans');
    }
};
