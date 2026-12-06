<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug')->unique();
            $table->string('kategori', 100)->nullable();
            $table->string('penulis', 100)->nullable();
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->enum('status', ['draft', 'terbit'])->default('draft');
            $table->timestamp('tanggal_terbit')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};