
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_keuangan', function (Blueprint $table) {
            $table->id();

            // Kode transaksi
            $table->string('kode_transaksi', 50)->unique();

            // Jenis transaksi
            $table->enum('jenis', ['pemasukan', 'pengeluaran']);

            // Kategori dan nominal
            $table->string('kategori', 100);
            $table->decimal('jumlah', 15, 2);

            // Keterangan transaksi
            $table->text('keterangan')->nullable();

            // Tanggal transaksi
            $table->date('tanggal');

            // Bukti transaksi
            $table->string('bukti_transaksi')->nullable();

            // Bendahara yang mencatat
            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->index(['jenis', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_keuangan');
    }
};
