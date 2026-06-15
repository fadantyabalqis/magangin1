<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            
            // Penilaian Industri (5 Kriteria)
            $table->integer('nilai_disiplin_industri')->nullable();
            $table->integer('nilai_kerjasama_industri')->nullable();
            $table->integer('nilai_tanggung_jawab_industri')->nullable();
            $table->integer('nilai_komunikasi_industri')->nullable();
            $table->integer('nilai_keterampilan_industri')->nullable();
            $table->double('rata_rata_industri', 5, 2)->nullable();
            
            // Penilaian Guru (4 Kriteria)
            $table->integer('nilai_kedisiplinan_guru')->nullable();
            $table->integer('nilai_keaktifan_guru')->nullable();
            $table->integer('nilai_sikap_guru')->nullable();
            $table->integer('nilai_tanggung_jawab_guru')->nullable();
            $table->double('rata_rata_guru', 5, 2)->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
