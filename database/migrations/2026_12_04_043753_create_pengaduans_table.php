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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('user_id');
            // $table->foreignId('pengguna_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('pengguna_id');
            $table->string('judul_pengaduan');
            $table->date('tgl_lapor');
            $table->enum('status_laporan', ['diterima', 'proses', 'selesai', 'ditolak'])->default('diterima');
            $table->string('lokasi');
            $table->enum('kategori', ['fasilitas_rusak', 'kebersihan', 'laka_lantas', 'lainnya']);
            $table->text('deskripsi');
            $table->string('lampiran');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pengguna_id')->references('id')->on('penggunas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
