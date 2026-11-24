<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotors', function (Blueprint $table) {
            $table->id();
            $table->integer('urutan')->default(1);
            $table->string('menu');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('hit')->default(0);
            $table->string('icon')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotors');
    }
};