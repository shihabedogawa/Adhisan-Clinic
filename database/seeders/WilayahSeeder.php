<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF;');

        DB::table('villages')->truncate();
        DB::table('districts')->truncate();
        DB::table('regencies')->truncate();
        DB::table('provinces')->truncate();

        DB::statement('PRAGMA foreign_keys = ON;');

        $basePath = database_path('seeders/data/');

        $this->importProvinces($basePath . 'provinces.csv');
        $this->importRegencies($basePath . 'regencies.csv');
        $this->importDistricts($basePath . 'districts.csv');
        $this->importVillages($basePath . 'villages.csv');
    }

    private function importProvinces($file)
    {
        $handle = fopen($file, 'r');

        while (($row = fgetcsv($handle)) !== false) {
            DB::table('provinces')->insert([
                'id'   => $row[0],
                'name' => $row[1]
            ]);
        }

        fclose($handle);
    }

    private function importRegencies($file)
    {
        $handle = fopen($file, 'r');

        while (($row = fgetcsv($handle)) !== false) {
            DB::table('regencies')->insert([
                'id'          => $row[0],
                'province_id' => $row[1],
                'name'        => $row[2]
            ]);
        }

        fclose($handle);
    }

    private function importDistricts($file)
    {
        $handle = fopen($file, 'r');

        while (($row = fgetcsv($handle)) !== false) {
            DB::table('districts')->insert([
                'id'        => $row[0],
                'city_id'=> $row[1],
                'name'      => $row[2]
            ]);
        }

        fclose($handle);
    }

    private function importVillages($file)
    {
        $handle = fopen($file, 'r');

        while (($row = fgetcsv($handle)) !== false) {
            DB::table('villages')->insertOrIgnore([
                'id'         => $row[0],
                'district_id'    => $row[1],
                'name'       => $row[2]
            ]);
        }

        fclose($handle);
    }
}
