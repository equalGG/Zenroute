<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kustomisasis', function (Blueprint $table) {
            $table->id();
            // Mengikat kustomisasi ke akun pengguna
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Membedakan apakah ini warna untuk 'jenis' kegiatan atau 'prioritas'
            $table->enum('tipe', ['jenis', 'prioritas']); 
            
            // Nama kegiatan/prioritas (misal: "Belanja" atau "Prio 5 (Sangat Santai)")
            $table->string('nama'); 
            
            // Menyimpan class Tailwind untuk warna (misal: "bg-purple-100")
            $table->string('warna_bg'); 
            $table->string('warna_text');
            $table->string('warna_border');
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kustomisasis');
    }
};