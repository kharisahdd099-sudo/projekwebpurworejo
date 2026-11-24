<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontens', function (Blueprint $table) {
            $table->id();

            $table->string('pengguna')->nullable();

            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->unsignedBigInteger('subkategori_id')->nullable();

            $table->integer('order')->default(1);
            $table->string('nama_konten');
            $table->text('konten')->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('hit')->default(0);

            $table->string('status')->default('Active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontens');
    }
};