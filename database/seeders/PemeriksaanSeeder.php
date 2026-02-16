<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemeriksaan;

class PemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_pemeriksaan' => 'HB',
                'nama_pemeriksaan' => 'Hemoglobin',
                'kategori' => 'Hematologi Rutin',
                'jenis_hasil' => 'numerik',
                'satuan' => 'g/dL',
                'harga' => 25000,
            ],
            [
                'kode_pemeriksaan' => 'LEU',
                'nama_pemeriksaan' => 'Leukosit',
                'kategori' => 'Hematologi Rutin',
                'jenis_hasil' => 'numerik',
                'satuan' => '10^3/uL',
                'harga' => 30000,
            ],
            [
                'kode_pemeriksaan' => 'GDP',
                'nama_pemeriksaan' => 'Gula Darah Puasa',
                'kategori' => 'Kimia Klinik',
                'jenis_hasil' => 'numerik',
                'satuan' => 'mg/dL',
                'harga' => 35000,
            ],
        ];

        foreach ($data as $item) {
            Pemeriksaan::firstOrCreate(
                ['kode_pemeriksaan' => $item['kode_pemeriksaan']],
                $item
            );
        }
    }
}
