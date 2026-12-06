
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_jadwal_salats', function (Blueprint $table) {
            $table->id();

            $table->string('nama_masjid', 150)
                  ->default('Masjid Al-Mujahidin');

            $table->decimal('latitude', 10, 7)
                  ->default(-7.1263056);

            $table->decimal('longitude', 10, 7)
                  ->default(108.2707222);

            $table->string('zona_waktu', 50)
                  ->default('Asia/Jakarta');

            $table->unsignedTinyInteger('metode_perhitungan')
                  ->default(20);

            $table->boolean('status_aktif')
                  ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_jadwal_salats');
    }
};
