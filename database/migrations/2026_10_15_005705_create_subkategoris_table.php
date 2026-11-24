<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subkategoris', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('kategori_id');

            // Nama pengguna atau OPD
            $table->string('pengguna')->nullable();

            // Nama subkategori
            $table->string('nama_subkategori');

            // Urutan subkategori
            $table->integer('order')->default(0);

            // Status subkategori
            $table->enum('status', ['Active', 'Inactive'])
                  ->default('Active');

            $table->timestamps();

            // Relasi dengan tabel kategori
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subkategoris');
    }
};