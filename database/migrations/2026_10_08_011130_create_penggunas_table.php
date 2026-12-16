<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggunas', function (Blueprint $table) {
            $table->id();

            $table->string('aplikasi', 150)->nullable();
            $table->string('pengguna', 150)->nullable();
            $table->string('username', 100)->unique();
            $table->string('password')->nullable();
            $table->string('role')->default('pegawai');
            $table->enum('status', [
                'Active',
                'Inactive',
            ])->default('Active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunas');
    }
};
