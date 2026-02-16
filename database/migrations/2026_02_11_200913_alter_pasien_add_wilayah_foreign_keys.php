<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasien', function (Blueprint $table) {

            // hapus kolom string lama
            $table->dropColumn(['propinsi', 'kota', 'kecamatan', 'desa']);

            // tambah foreign key baru
            $table->foreignId('province_id')->nullable()->constrained('provinces');
            $table->foreignId('regency_id')->nullable()->constrained('regencies');
            $table->foreignId('district_id')->nullable()->constrained('districts');
            $table->foreignId('village_id')->nullable()->constrained('villages');

        });
    }

    public function down(): void
    {
        Schema::table('pasien', function (Blueprint $table) {

            $table->dropForeign(['province_id']);
            $table->dropForeign(['regency_id']);
            $table->dropForeign(['district_id']);
            $table->dropForeign(['village_id']);

            $table->dropColumn([
                'province_id',
                'regency_id',
                'district_id',
                'village_id'
            ]);

            // kembalikan string lama kalau rollback
            $table->string('propinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('desa')->nullable();
        });
    }

};
