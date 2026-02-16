<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// IMPORT SEMUA SEEDER YANG DIPAKAI
use Database\Seeders\PasienSeeder;
use Database\Seeders\PemeriksaanSeeder;
use Database\Seeders\NilaiRujukanSeeder;
use Database\Seeders\ReagenSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ======================
        // ADMIN
        // ======================
        User::firstOrCreate(
            ['email' => 'admin@lab.test'],
            [
                'nama' => 'Admin Klinik',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
        // ======================
        // ANALIS
        // ======================
        User::firstOrCreate(
            ['email' => 'analis@lab.test'],
            [
                'nama' => 'Analis Laboratorium',
                'password' => Hash::make('password'),
                'role' => 'analis',
            ]
        );

        // ======================
        // DOKTER
        // ======================
        User::firstOrCreate(
            ['email' => 'dokter@lab.test'],
            [
                'nama' => 'Dokter Validator',
                'password' => Hash::make('password'),
                'role' => 'dokter',
            ]
        );

        // ======================
        // MASTER DATA
        // ======================
        $this->call([
            PasienSeeder::class,
            PemeriksaanSeeder::class,
            NilaiRujukanSeeder::class,
            ReagenSeeder::class,
            KunjunganSeeder::class,
            OrderSeeder::class,
            WilayahSeeder::class,
        ]);
    }
}
