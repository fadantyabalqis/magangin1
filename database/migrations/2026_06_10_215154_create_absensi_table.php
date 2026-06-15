<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->double('lat_masuk', 10, 8)->nullable();
            $table->double('lng_masuk', 11, 8)->nullable();
            $table->double('lat_pulang', 10, 8)->nullable();
            $table->double('lng_pulang', 11, 8)->nullable();
            $table->string('foto_masuk')->nullable();
            $table->string('foto_pulang')->nullable();
            $table->enum('status_masuk', ['hadir', 'terlambat', 'tidak_hadir', 'sakit', 'izin'])->default('hadir');
            $table->enum('status_pulang', ['hadir', 'cepat_pulang'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
