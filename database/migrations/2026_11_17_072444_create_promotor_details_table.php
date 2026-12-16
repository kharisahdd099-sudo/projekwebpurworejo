
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotor_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('promotor_id')
                ->constrained('promotors')
                ->cascadeOnDelete();

            $table->integer('urutan')->default(1);
            $table->string('tipe', 50);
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
        Schema::dropIfExists('promotor_details');
    }
};
