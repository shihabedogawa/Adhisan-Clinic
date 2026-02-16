<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemeriksaan;
use App\Models\NilaiRujukan;

class NilaiRujukanSeeder extends Seeder
{
    public function run(): void
    {
        $hb = Pemeriksaan::where('kode_pemeriksaan', 'HB')->first();
        $leu = Pemeriksaan::where('kode_pemeriksaan', 'LEU')->first();
        $gdp = Pemeriksaan::where('kode_pemeriksaan', 'GDP')->first();

        if ($hb) {
            // Laki-laki
            NilaiRujukan::firstOrCreate([
                'pemeriksaan_id' => $hb->id,
                'usia_min' => 18,
                'usia_max' => 60,
                'jenis_kelamin' => 'L',
            ], [
                'nilai_min' => 13,
                'nilai_max' => 17,
            ]);

            // Perempuan
            NilaiRujukan::firstOrCreate([
                'pemeriksaan_id' => $hb->id,
                'usia_min' => 18,
                'usia_max' => 60,
                'jenis_kelamin' => 'P',
            ], [
                'nilai_min' => 12,
                'nilai_max' => 15,
            ]);
        }

        // LEUKOSIT
        if ($leu) {
            // Laki-laki
            NilaiRujukan::firstOrCreate([
                'pemeriksaan_id' => $leu->id,
                'usia_min' => 0,
                'usia_max' => 120,
                'jenis_kelamin' => 'L',
            ], [
                'nilai_min' => 4,
                'nilai_max' => 11,
            ]);

            // Perempuan
            NilaiRujukan::firstOrCreate([
                'pemeriksaan_id' => $leu->id,
                'usia_min' => 0,
                'usia_max' => 120,
                'jenis_kelamin' => 'P',
            ], [
                'nilai_min' => 4,
                'nilai_max' => 11,
            ]);
        }

        // GULA DARAH PUASA
        if ($gdp) {
            // Laki-laki
            NilaiRujukan::firstOrCreate([
                'pemeriksaan_id' => $gdp->id,
                'usia_min' => 18,
                'usia_max' => 120,
                'jenis_kelamin' => 'L',
            ], [
                'nilai_min' => 70,
                'nilai_max' => 110,
            ]);

            // Perempuan
            NilaiRujukan::firstOrCreate([
                'pemeriksaan_id' => $gdp->id,
                'usia_min' => 18,
                'usia_max' => 120,
                'jenis_kelamin' => 'P',
            ], [
                'nilai_min' => 70,
                'nilai_max' => 110,
            ]);
        }
    }
}
