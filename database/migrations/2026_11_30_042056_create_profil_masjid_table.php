<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_masjid', function (Blueprint $table) {
            $table->id();

            // Identitas Masjid
            $table->string('nama_masjid', 150);
            $table->string('nama_resmi', 150)->nullable();
            $table->string('alamat')->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kabupaten', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Informasi Kontak
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('website')->nullable();

            // Deskripsi Masjid
            $table->text('deskripsi')->nullable();
            $table->text('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();

            // Media
            $table->string('logo')->nullable();
            $table->string('foto_masjid')->nullable();

            // Lokasi
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('maps_embed')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_masjid');
    }
};
