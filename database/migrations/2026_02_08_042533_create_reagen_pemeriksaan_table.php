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
        Schema::create('reagen_pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reagen_id')->constrained('reagen');
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaan');
            $table->integer('jumlah_pakai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reagen_pemeriksaan');
    }
};
