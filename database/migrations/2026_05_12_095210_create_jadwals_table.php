<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->uuid('id_kegiatan')->primary(); // Primary key UUID
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->string('deskripsi');
            $table->integer('durasi_kegiatan');
            $table->enum('jenis_kegiatan', ['belajar', 'kerja', 'istirahat', 'meeting']);
            $table->enum('prioritas', ['1', '2', '3', '4']);
            $table->enum('status', ['belum', 'selesai'])->default('belum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};