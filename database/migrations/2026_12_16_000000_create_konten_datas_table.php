<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konten_datas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konten_id')
                ->constrained('kontens')
                ->cascadeOnDelete();
            $table->integer('order')->default(1);
            $table->string('tipe', 100);
            $table->integer('height')->nullable();
            $table->text('url');
            $table->integer('col')->default(1);
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('status', 20)->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_datas');
    }
};
