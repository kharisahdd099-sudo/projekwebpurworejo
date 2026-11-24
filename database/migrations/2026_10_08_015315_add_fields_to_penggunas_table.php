<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penggunas', function (Blueprint $table) {
            $table->string('aplikasi', 150)->nullable()->after('id');
            $table->string('pengguna', 150)->nullable()->after('aplikasi');
            $table->string('username', 100)->nullable()->after('pengguna');
            $table->enum('status', ['Active', 'Inactive'])
                ->default('Active')
                ->after('username');
        });
    }

    public function down(): void
    {
        Schema::table('penggunas', function (Blueprint $table) {
            $table->dropColumn([
                'aplikasi',
                'pengguna',
                'username',
                'status',
            ]);
        });
    }
};