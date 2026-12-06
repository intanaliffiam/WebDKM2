
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();

            // Identitas donatur
            $table->string('nama_donatur', 150);
            $table->string('nomor_telepon', 30)->nullable();
            $table->string('email')->nullable();

            // Informasi donasi
            $table->string('kategori_donasi', 100);
            $table->decimal('jumlah', 15, 2);
            $table->string('metode_pembayaran', 50);
            $table->string('bukti_transfer')->nullable();
            $table->text('pesan')->nullable();

            // Status validasi Bendahara
            $table->string('status', 30)->default('menunggu');
            $table->foreignId('divalidasi_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('tanggal_validasi')->nullable();
            $table->text('catatan_validasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
