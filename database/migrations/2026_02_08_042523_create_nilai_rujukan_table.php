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
        Schema::create('nilai_rujukan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaan');
            $table->integer('usia_min');
            $table->integer('usia_max');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->decimal('nilai_min', 8, 2)->nullable();
            $table->decimal('nilai_max', 8, 2)->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_rujukan');
    }
};
