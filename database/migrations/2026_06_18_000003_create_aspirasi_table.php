<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->string('id_aspirasi', 20)->primary();
            $table->string('id_kategori', 20);
            $table->string('id_departemen', 20);
            $table->string('judul', 150);
            $table->string('deskripsi', 255);
            $table->string('lampiran', 255); // stores photo/video path
            $table->string('status', 25); // di proses, di tinjau, di ajukan, di tolak, di setujui
            $table->string('alasan_penolakan', 255)->nullable();
            $table->string('dokumentasi_persetujuan', 255)->nullable();
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('cascade');
            $table->foreign('id_departemen')->references('id_departemen')->on('departemen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
