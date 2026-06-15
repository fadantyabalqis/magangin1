<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nisn');
            $table->string('nama');
            $table->string('no_hp');
            $table->foreignId('kelas_pkl_id')->nullable()->constrained('kelas_pkl')->onDelete('set null');
            $table->foreignId('guru_id')->nullable()->constrained('guru')->onDelete('set null');
            $table->foreignId('industri_id')->nullable()->constrained('industri')->onDelete('set null');
            $table->foreignId('lokasi_pkl_id')->nullable()->constrained('lokasi_pkl')->onDelete('set null');
            $table->foreignId('periode_pkl_id')->nullable()->constrained('periode_pkl')->onDelete('set null');
            $table->time('jam_masuk')->default('07:00');
            $table->time('jam_pulang')->default('15:00');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
