<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use Illuminate\Support\Str;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nik' => '6171010101010001',
                'nama' => 'Budi Santoso',
                'tanggal_lahir' => '1988-04-12',
                'jenis_kelamin' => 'L',
                'alamat' => 'Singkawang Tengah',
                'no_hp' => '081234567890',
            ],
            [
                'nik' => '6171010101010002',
                'nama' => 'Siti Aminah',
                'tanggal_lahir' => '1992-08-23',
                'jenis_kelamin' => 'P',
                'alamat' => 'Singkawang Barat',
                'no_hp' => '081298765432',
            ],
            [
                'nik' => '6171010101010003',
                'nama' => 'Andi Pratama',
                'tanggal_lahir' => '2001-01-15',
                'jenis_kelamin' => 'L',
                'alamat' => 'Singkawang Selatan',
                'no_hp' => '082112223333',
            ],
        ];

        foreach ($data as $item) {
            Pasien::firstOrCreate(
                ['nik' => $item['nik']],
                [
                    'no_rm' => $this->generateNoRM(),
                    'nama' => $item['nama'],
                    'tanggal_lahir' => $item['tanggal_lahir'],
                    'jenis_kelamin' => $item['jenis_kelamin'],
                    'alamat' => $item['alamat'],
                    'no_hp' => $item['no_hp'],
                ]
            );
        }
    }

    /**
     * Generate No RM sederhana
     */
    private function generateNoRM(): string
    {
        return 'RM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
    }
}
