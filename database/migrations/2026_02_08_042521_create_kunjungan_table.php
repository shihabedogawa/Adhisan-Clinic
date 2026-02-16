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
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien');
            $table->dateTime('tanggal_kunjungan');
            $table->enum('sumber_order', ['dokter', 'pasien']);
            $table->foreignId('dokter_pengirim_id')->nullable()->constrained('dokter_pengirim');
            $table->enum('status_kunjungan', ['terdaftar', 'proses', 'selesai']);
            $table->timestamps();
        }); 

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
