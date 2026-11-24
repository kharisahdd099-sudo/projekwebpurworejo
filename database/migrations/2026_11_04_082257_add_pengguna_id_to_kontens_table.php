<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kontens', 'pengguna_id')) {
            Schema::table('kontens', function (Blueprint $table) {
                $table->foreignId('pengguna_id')
                    ->nullable()
                    ->constrained('penggunas')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kontens', 'pengguna_id')) {
            Schema::table('kontens', function (Blueprint $table) {
                $table->dropColumn('pengguna_id');
            });
        }
    }
};
