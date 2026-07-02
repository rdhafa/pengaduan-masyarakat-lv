<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('isi_laporan');
            $table->string('foto', 255);
            $table->enum('status', ['menunggu', 'proses', 'selesai'])->default('menunggu');
            // Tanggapan disimpan langsung di sini (merge dari tabel tanggapan lama)
            $table->text('tanggapan')->nullable();
            $table->dateTime('tgl_tanggapan')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps(); // created_at dipakai sebagai tgl_pengaduan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
