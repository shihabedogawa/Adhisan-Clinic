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
        Schema::create('hasil_pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_detail_id')->constrained('order_detail')->cascadeOnDelete();
            $table->string('nilai_hasil');
            $table->foreignId('analis_id')->constrained('users');
            $table->foreignId('dokter_validasi_id')->nullable()->constrained('users');
            $table->dateTime('waktu_pemeriksaan');
            $table->enum('interpretasi', ['normal', 'abnormal'])->nullable();
            $table->enum('status_hasil', ['pending', 'proses', 'selesai'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_pemeriksaan');
    }
};
