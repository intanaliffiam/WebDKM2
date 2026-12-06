
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            // Kode peminjaman
            $table->string('kode_peminjaman', 50)->unique();

            // Identitas peminjam
            $table->string('nama_peminjam', 150);
            $table->string('nomor_telepon', 30)->nullable();
            $table->text('alamat')->nullable();

            // Informasi pinjaman
            $table->decimal('jumlah_pinjaman', 15, 2);
            $table->text('keperluan');

            // Tanggal pengajuan dan jatuh tempo
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_jatuh_tempo')->nullable();

            // Status pengajuan
            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
                'lunas',
                'belum_lunas'
            ])->default('menunggu');

            // Ketua DKM yang menyetujui atau menolak
            $table->foreignId('disetujui_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_keputusan')->nullable();
            $table->text('catatan_keputusan')->nullable();

            // Bendahara yang mencatat pengajuan
            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
