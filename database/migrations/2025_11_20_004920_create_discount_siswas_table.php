<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('discount_siswa', function (Blueprint $table) {
            $table->id();
            $table->integer('id_siswa');
            $table->string('prestasi');
            $table->enum('tipe', ['nominal', 'semester'])->default('nominal');
            $table->decimal('total_discount', 10, 2)->nullable();
            $table->string('semester')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_siswa');
    }
};
