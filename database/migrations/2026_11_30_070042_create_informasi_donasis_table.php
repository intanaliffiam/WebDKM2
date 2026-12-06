
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasi_donasis', function (Blueprint $table) {
            $table->id();

            // Informasi utama donasi
            $table->string('judul')->default('Informasi Donasi');
            $table->text('deskripsi')->nullable();
            $table->text('tujuan_donasi')->nullable();

            // Program donasi
            $table->longText('program_donasi')->nullable();

            // Informasi rekening
            $table->string('nama_bank')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('atas_nama')->nullable();

            // QRIS
            $table->string('gambar_qris')->nullable();

            // Status publikasi
            $table->boolean('status_aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_donasis');
    }
};
