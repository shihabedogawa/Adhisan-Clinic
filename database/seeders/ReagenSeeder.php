<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reagen;

class ReagenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_reagen' => 'Reagen Hematologi',
                'stok_awal' => 100,
                'stok_sisa' => 100,
                'stok_minimum' => 20,
                'satuan' => 'tes',
            ],
            [
                'nama_reagen' => 'Reagen Kimia Klinik',
                'stok_awal' => 80,
                'stok_sisa' => 15, // sengaja rendah → stok kritis
                'stok_minimum' => 20,
                'satuan' => 'tes',
            ],
            [
                'nama_reagen' => 'Reagen Urinalisa',
                'stok_awal' => 50,
                'stok_sisa' => 50,
                'stok_minimum' => 10,
                'satuan' => 'strip',
            ],
        ];

        foreach ($data as $item) {
            Reagen::firstOrCreate(
                ['nama_reagen' => $item['nama_reagen']],
                $item
            );
        }
    }
}