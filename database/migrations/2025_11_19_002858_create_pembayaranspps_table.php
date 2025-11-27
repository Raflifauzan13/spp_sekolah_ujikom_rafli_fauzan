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
        Schema::create('pembayaranspps', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->integer('id_siswa');
            $table->integer('id_spp');
            $table->string('bulan');
            $table->integer('id_discount_siswa')->nullable();
            $table->timestamp('order_date');
            $table->decimal('final_nominal', 10 ,2);
            $table->decimal('jumlah_bayar', 10, 2);
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaranspps');
    }
};
