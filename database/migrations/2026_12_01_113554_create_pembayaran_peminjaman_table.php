
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_peminjaman', function (Blueprint $table) {
            $table->id();

            // Relasi ke data peminjaman
            $table->foreignId('peminjaman_id')
                ->constrained('peminjaman')
                ->cascadeOnDelete();

            // Kode pembayaran
            $table->string('kode_pembayaran', 50)->unique();

            // Nominal pembayaran
            $table->decimal('jumlah_bayar', 15, 2);

            // Tanggal pembayaran
            $table->date('tanggal_bayar');

            // Metode pembayaran
            $table->string('metode_pembayaran', 50);

            // Bukti pembayaran
            $table->string('bukti_pembayaran')->nullable();

            // Bendahara yang mencatat pembayaran
            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_peminjaman');
    }
};
