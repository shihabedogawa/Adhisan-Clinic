<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\Kunjungan;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $pasien = Pasien::first();

        if (! $pasien) {
            return;
        }

        Kunjungan::firstOrCreate(
            [
                'pasien_id' => $pasien->id,
                'tanggal_kunjungan' => today(),
            ],
            [
                'sumber_order' => 'pasien',
                'status_kunjungan' => 'proses',
            ]
        );
    }
}
