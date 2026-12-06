
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utang_masjid', function (Blueprint $table) {
            $table->id();

            // Kode utang
            $table->string('kode_utang', 50)->unique();

            // Identitas pihak pemberi pinjaman
            $table->string('nama_pemberi_utang', 150);
            $table->string('nomor_telepon', 30)->nullable();

            // Informasi utang
            $table->string('kategori', 100);
            $table->decimal('jumlah_utang', 15, 2);
            $table->decimal('jumlah_dibayar', 15, 2)->default(0);

            $table->text('keterangan')->nullable();

            // Tanggal utang
            $table->date('tanggal_utang');
            $table->date('tanggal_jatuh_tempo')->nullable();

            // Status pembayaran
            $table->enum('status', [
                'belum_lunas',
                'sebagian',
                'lunas'
            ])->default('belum_lunas');

            // Bendahara yang mencatat
            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utang_masjid');
    }
};
